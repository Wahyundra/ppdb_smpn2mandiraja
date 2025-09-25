<?php
include 'admin_header.php';

$tahun_ajaran = '2025/2026'; // Hardcoded for this example
$proses_selesai = false;
$error_message = '';

// Handle form submission untuk memulai proses seleksi
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mulai_seleksi'])) {
    
    $mysqli->begin_transaction();
    try {
        // 1. Hapus data seleksi lama
        $mysqli->query("DELETE FROM seleksi");

        // 2. Ambil kuota
        $kuota_result = $mysqli->query("SELECT jalur, jumlah_kuota FROM kuota WHERE tahun_ajaran = '$tahun_ajaran'");
        $kuota = [];
        while($row = $kuota_result->fetch_assoc()) {
            $kuota[$row['jalur']] = (int)$row['jumlah_kuota'];
        }
        if (empty($kuota) || !isset($kuota['akademik']) || !isset($kuota['non-akademik']) || !isset($kuota['afirmasi'])) {
            throw new Exception("Kuota belum diatur untuk semua jalur pada tahun ajaran $tahun_ajaran. Silakan atur di halaman Pengaturan Kuota.");
        }

        // 3. Ambil semua pendaftar yang sudah diverifikasi
        $pendaftar_sql = "SELECT id, jalur_pendaftaran, rata_rata_rapor FROM calon_siswa WHERE status = 'diverifikasi'";
        $pendaftar_result = $mysqli->query($pendaftar_sql);
        $pendaftar_list = [];
        while($row = $pendaftar_result->fetch_assoc()) {
            $pendaftar_list[] = $row;
        }

        // 4. Hitung skor dan insert ke tabel seleksi
        $stmt_insert = $mysqli->prepare("INSERT INTO seleksi (calon_siswa_id, skor_total) VALUES (?, ?)");

        foreach ($pendaftar_list as $pendaftar) {
            $skor = 0;
            if ($pendaftar['jalur_pendaftaran'] == 'akademik') {
                $skor = $pendaftar['rata_rata_rapor'] ? $pendaftar['rata_rata_rapor'] : 0;
            } elseif ($pendaftar['jalur_pendaftaran'] == 'non-akademik') {
                // Skor non-akademik bisa diambil dari tabel prestasi jika sudah diimplementasikan
                $skor = 85; // Contoh skor default
            } elseif ($pendaftar['jalur_pendaftaran'] == 'afirmasi') {
                $skor = 100; // Prioritas
            }
            $stmt_insert->bind_param("id", $pendaftar['id'], $skor);
            $stmt_insert->execute();
        }
        $stmt_insert->close();

        // 5. Lakukan perangkingan dan update hasil
        $jalur_pendaftaran_list = ['akademik', 'non-akademik', 'afirmasi'];
        foreach($jalur_pendaftaran_list as $jalur) {
            $kuota_jalur = isset($kuota[$jalur]) ? $kuota[$jalur] : 0;
            
            $sql_rank = "
                SELECT s.id_seleksi
                FROM seleksi s
                JOIN calon_siswa cs ON s.calon_siswa_id = cs.id
                WHERE cs.jalur_pendaftaran = ?
                ORDER BY s.skor_total DESC, cs.tanggal_daftar ASC
            ";
            $stmt_rank = $mysqli->prepare($sql_rank);
            $stmt_rank->bind_param("s", $jalur);
            $stmt_rank->execute();
            $result_rank = $stmt_rank->get_result();
            
            $current_rank = 1;
            while($seleksi_row = $result_rank->fetch_assoc()) {
                $id_seleksi = $seleksi_row['id_seleksi'];
                $hasil = ($current_rank <= $kuota_jalur) ? 'diterima' : 'ditolak';
                
                $sql_update_hasil = "UPDATE seleksi SET ranking = ?, hasil = ? WHERE id_seleksi = ?";
                $stmt_update = $mysqli->prepare($sql_update_hasil);
                $stmt_update->bind_param("isi", $current_rank, $hasil, $id_seleksi);
                $stmt_update->execute();
                $stmt_update->close();
                
                $current_rank++;
            }
            $stmt_rank->close();
        }

        $mysqli->commit();
        $proses_selesai = true;

    } catch (Exception $e) {
        $mysqli->rollback();
        $error_message = "Proses seleksi gagal: " . $e->getMessage();
    }
}

?>

<h1 class="h2">Proses Seleksi dan Perangkingan</h1>
<p>Halaman ini digunakan untuk memulai proses seleksi dan melihat hasilnya. Proses ini akan menghitung skor, membuat peringkat, dan menentukan kelulusan berdasarkan kuota.</p>

<?php if ($error_message): ?>
<div class="alert alert-danger">
    <?php echo $error_message; ?>
</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">Mulai Proses Seleksi</div>
    <div class="card-body">
        <p><strong>Peringatan:</strong> Menjalankan proses ini akan menghapus hasil seleksi sebelumnya dan menggantinya dengan yang baru berdasarkan data pendaftar yang telah diverifikasi saat ini. Pastikan semua data sudah benar dan kuota sudah diatur.</p>
        <form method="POST" action="ranking.php" onsubmit="return confirm('Apakah Anda yakin ingin memulai proses seleksi? Tindakan ini tidak dapat dibatalkan.');">
            <button type="submit" name="mulai_seleksi" class="btn btn-lg btn-danger">Mulai Proses Seleksi & Perangkingan</button>
        </form>
    </div>
</div>

<?php if ($proses_selesai): ?>
<div class="alert alert-success">
    Proses seleksi dan perangkingan telah berhasil dijalankan.
</div>
<?php endif; ?>

<h2 class="mt-5">Hasil Seleksi Final</h2>
<p>Tabel di bawah ini adalah hasil akhir yang akan ditampilkan kepada siswa jika sudah dipublikasikan.</p>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Ranking</th>
                <th>No. Pendaftaran</th>
                <th>Nama Siswa</th>
                <th>Jalur</th>
                <th>Skor</th>
                <th>Hasil</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql_hasil = "
                SELECT 
                    s.ranking, 
                    cs.nomor_pendaftaran, 
                    cs.nama_lengkap, 
                    cs.jalur_pendaftaran, 
                    s.skor_total, 
                    s.hasil 
                FROM seleksi s
                JOIN calon_siswa cs ON s.calon_siswa_id = cs.id
                ORDER BY cs.jalur_pendaftaran, s.ranking ASC
            ";
            $hasil_result = $mysqli->query($sql_hasil);
            if ($hasil_result && $hasil_result->num_rows > 0):
                while($row = $hasil_result->fetch_assoc()):
                    $hasil = $row['hasil'];
                    $row_class = '';
                    if ($hasil == 'diterima') $row_class = 'table-success';
                    if ($hasil == 'ditolak') $row_class = 'table-danger';
            ?>
            <tr class="<?php echo $row_class; ?>">
                <td><?php echo htmlspecialchars($row['ranking']); ?></td>
                <td><?php echo htmlspecialchars($row['nomor_pendaftaran']); ?></td>
                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?php echo ucfirst(htmlspecialchars($row['jalur_pendaftaran'])); ?></td>
                <td><?php echo htmlspecialchars($row['skor_total']); ?></td>
                <td><strong><?php echo ucfirst(htmlspecialchars($row['hasil'])); ?></strong></td>
            </tr>
            <?php
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="6" class="text-center">Belum ada hasil seleksi. Silakan jalankan proses seleksi terlebih dahulu.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<?php
$mysqli->close();
include 'admin_footer.php';
?>