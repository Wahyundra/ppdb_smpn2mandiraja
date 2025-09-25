<?php
include 'includes/header.php';
include 'config.php';

// Tentukan jalur aktif (default ke afirmasi)
$jalur_aktif = isset($_GET['jalur']) ? $_GET['jalur'] : 'afirmasi';
$allowed_jalur = ['afirmasi', 'akademik', 'non-akademik'];
if (!in_array($jalur_aktif, $allowed_jalur)) {
    $jalur_aktif = 'afirmasi';
}

// Ambil query pencarian
$search_query = isset($_GET['search']) ? $mysqli->real_escape_string(trim($_GET['search'])) : '';

// Ambil data kuota untuk jalur aktif
$stmt_kuota = $mysqli->prepare("SELECT jumlah_kuota FROM kuota WHERE jalur = ? AND tahun_ajaran = '2025/2026'");
$stmt_kuota->bind_param("s", $jalur_aktif);
$stmt_kuota->execute();
$kuota_result = $stmt_kuota->get_result();
$kuota = $kuota_result->fetch_assoc();
$jumlah_kuota = $kuota ? $kuota['jumlah_kuota'] : 0;
$stmt_kuota->close();

// Siapkan query berdasarkan jalur aktif
$sql_jurnal = "";
switch ($jalur_aktif) {
    case 'afirmasi':
        $sql_jurnal = "SELECT nama_lengkap, nomor_pendaftaran, is_disabilitas, jarak_rumah AS metrik_sort_1, null AS metrik_sort_2 FROM calon_siswa WHERE jalur_pendaftaran = 'afirmasi' ORDER BY is_disabilitas DESC, jarak_rumah ASC, tanggal_daftar ASC";
        break;
    case 'akademik':
        $sql_jurnal = "SELECT nama_lengkap, nomor_pendaftaran, rata_rata_rapor AS metrik_sort_1, null AS metrik_sort_2 FROM calon_siswa WHERE jalur_pendaftaran = 'akademik' ORDER BY rata_rata_rapor DESC, tanggal_daftar ASC";
        break;
    case 'non-akademik':
        $sql_jurnal = "SELECT cs.nama_lengkap, cs.nomor_pendaftaran, p.nama_prestasi AS metrik_sort_1, p.skor_prestasi AS metrik_sort_2 FROM calon_siswa cs LEFT JOIN prestasi p ON cs.id = p.calon_siswa_id WHERE cs.jalur_pendaftaran = 'non-akademik' ORDER BY p.skor_prestasi DESC, cs.tanggal_daftar ASC";
        break;
}

$jurnal_result = $mysqli->query($sql_jurnal);

// Fungsi untuk masking nomor pendaftaran demi privasi
function mask_nomor_pendaftaran($nomor) {
    if (strlen($nomor) > 8) {
        return substr($nomor, 0, 8) . '...' . substr($nomor, -4);
    }
    return $nomor;
}
?>

<h2>Jurnal Pendaftaran Siswa Baru</h2>
<p>Halaman ini menampilkan daftar pendaftar secara langsung berdasarkan urutan seleksi untuk setiap jalur.</p>

<!-- Navigasi Tab -->
<ul class="nav nav-tabs nav-fill mb-4">
    <li class="nav-item">
        <a class="nav-link <?php if ($jalur_aktif == 'afirmasi') echo 'active'; ?>" href="?jalur=afirmasi">Jalur Afirmasi</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php if ($jalur_aktif == 'akademik') echo 'active'; ?>" href="?jalur=akademik">Jalur Prestasi Akademik</a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?php if ($jalur_aktif == 'non-akademik') echo 'active'; ?>" href="?jalur=non-akademik">Jalur Prestasi Non-Akademik</a>
    </li>
</ul>

<!-- Form Pencarian -->
<div class="card bg-light mb-4">
    <div class="card-body">
        <form action="pengumuman.php" method="GET" class="row g-2 align-items-center">
            <div class="col-md-9">
                <label for="search" class="visually-hidden">Cari Nomor Pendaftaran</label>
                <input type="text" class="form-control" name="search" id="search" placeholder="Ketik nomor pendaftaran untuk menyorot pendaftar..." value="<?php echo htmlspecialchars($search_query); ?>">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Cari di Jurnal</button>
            </div>
            <input type="hidden" name="jalur" value="<?php echo $jalur_aktif; ?>">
        </form>
    </div>
</div>

<!-- Konten Jurnal -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Jurnal Pendaftaran: <?php echo ucfirst(str_replace('-', ' ', $jalur_aktif)); ?></h4>
        <span class="badge bg-primary fs-6">Kuota: <?php echo $jumlah_kuota; ?> Siswa</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Ranking</th>
                        <th>No. Pendaftaran</th>
                        <?php 
                        // Header tabel dinamis sesuai jalur
                        if ($jalur_aktif == 'afirmasi') {
                            echo '<th>Prioritas Disabilitas</th><th>Jarak Rumah</th>';
                        } elseif ($jalur_aktif == 'akademik') {
                            echo '<th>Rata-rata Rapor</th>';
                        } else {
                            echo '<th>Nama Prestasi</th><th>Skor</th>';
                        }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($jurnal_result && $jurnal_result->num_rows > 0): ?>
                        <?php $rank = 1; ?>
                        <?php while($row = $jurnal_result->fetch_assoc()): ?>
                            <?php
                            $highlight_class = '';
                            $highlight_id = '';
                            if (!empty($search_query) && $row['nomor_pendaftaran'] == $search_query) {
                                $highlight_class = 'table-warning border border-2 border-primary';
                                $highlight_id = 'id="highlight-row"';
                            }
                            
                            $kuota_class = ($rank <= $jumlah_kuota) ? 'table-success' : '';
                            ?>
                            <tr <?php echo $highlight_id; ?> class="<?php echo $kuota_class; ?> <?php echo $highlight_class; ?>">
                                <td><?php echo $rank++; ?></td>
                                <td><?php echo htmlspecialchars(mask_nomor_pendaftaran($row['nomor_pendaftaran'])); ?></td>
                                <?php 
                                if ($jalur_aktif == 'afirmasi') {
                                    $disabilitas_badge = $row['is_disabilitas'] == 1 ? '<span class="badge bg-info text-dark">Ya</span>' : 'Tidak';
                                    echo '<td>' . $disabilitas_badge . '</td>';
                                    echo '<td>' . htmlspecialchars($row['metrik_sort_1']) . ' meter</td>';
                                } elseif ($jalur_aktif == 'akademik') {
                                    echo '<td>' . htmlspecialchars(number_format($row['metrik_sort_1'], 2)) . '</td>';
                                } else {
                                    echo '<td>' . htmlspecialchars($row['metrik_sort_1']) . '</td>';
                                    echo '<td>' . htmlspecialchars($row['metrik_sort_2']) . '</td>';
                                }
                                ?>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center">Belum ada pendaftar untuk jalur ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <!-- <div class="mt-3">
            <span class="badge bg-success">&nbsp;</span> = Peringkat sementara masuk kuota.
            <span class="badge table-warning border border-primary ms-2">&nbsp;</span> = Hasil pencarian Anda.
        </div> -->
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const highlightedRow = document.getElementById('highlight-row');
    if (highlightedRow) {
        highlightedRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
</script>

<?php
include 'includes/footer.php';
?>