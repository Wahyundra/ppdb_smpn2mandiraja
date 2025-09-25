<?php
include 'admin_header.php';

$tahun_ajaran = '2025/2026'; // Hardcoded for this example

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kuota_akademik = intval($_POST['kuota_akademik']);
    $kuota_non_akademik = intval($_POST['kuota_non_akademik']);
    $kuota_afirmasi = intval($_POST['kuota_afirmasi']);

    $jalur_kuota = [
        'akademik' => $kuota_akademik,
        'non-akademik' => $kuota_non_akademik,
        'afirmasi' => $kuota_afirmasi
    ];

    $mysqli->begin_transaction();
    try {
        foreach ($jalur_kuota as $jalur => $jumlah) {
            // Cek apakah sudah ada data untuk tahun dan jalur ini
            $check_sql = "SELECT id_kuota FROM kuota WHERE tahun_ajaran = ? AND jalur = ?";
            $stmt_check = $mysqli->prepare($check_sql);
            $stmt_check->bind_param("ss", $tahun_ajaran, $jalur);
            $stmt_check->execute();
            $result = $stmt_check->get_result();

            if ($result->num_rows > 0) {
                // Update
                $id_kuota = $result->fetch_assoc()['id_kuota'];
                $sql = "UPDATE kuota SET jumlah_kuota = ? WHERE id_kuota = ?";
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param("ii", $jumlah, $id_kuota);
            } else {
                // Insert
                $sql = "INSERT INTO kuota (tahun_ajaran, jalur, jumlah_kuota) VALUES (?, ?, ?)";
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param("ssi", $tahun_ajaran, $jalur, $jumlah);
            }
            
            if (!$stmt->execute()) {
                throw new Exception("Gagal menyimpan kuota untuk jalur " . $jalur);
            }
            $stmt->close();
            $stmt_check->close();
        }
        $mysqli->commit();
        echo "<div class='alert alert-success'>Pengaturan kuota berhasil disimpan.</div>";
    } catch (Exception $e) {
        $mysqli->rollback();
        echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $e->getMessage() . "</div>";
    }
}

// Ambil data kuota saat ini
$sql_get_kuota = "SELECT jalur, jumlah_kuota FROM kuota WHERE tahun_ajaran = '$tahun_ajaran'";
$result_kuota = $mysqli->query($sql_get_kuota);
$kuota_sekarang = [
    'akademik' => 0,
    'non-akademik' => 0,
    'afirmasi' => 0
];
if ($result_kuota) {
    while($row = $result_kuota->fetch_assoc()) {
        $kuota_sekarang[$row['jalur']] = $row['jumlah_kuota'];
    }
}
?>

<h1 class="h2">Pengaturan Kuota Pendaftaran</h1>
<p>Atur jumlah siswa yang akan diterima untuk setiap jalur pendaftaran pada tahun ajaran <strong><?php echo $tahun_ajaran; ?></strong>.</p>

<div class="card">
    <div class="card-header">
        Form Kuota
    </div>
    <div class="card-body">
        <form method="POST" action="kuota.php">
            <div class="mb-3">
                <label for="kuota_akademik" class="form-label">Kuota Jalur Prestasi Akademik</label>
                <input type="number" class="form-control" id="kuota_akademik" name="kuota_akademik" value="<?php echo $kuota_sekarang['akademik']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="kuota_non_akademik" class="form-label">Kuota Jalur Prestasi Non-Akademik</label>
                <input type="number" class="form-control" id="kuota_non_akademik" name="kuota_non_akademik" value="<?php echo $kuota_sekarang['non-akademik']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="kuota_afirmasi" class="form-label">Kuota Jalur Afirmasi</label>
                <input type="number" class="form-control" id="kuota_afirmasi" name="kuota_afirmasi" value="<?php echo $kuota_sekarang['afirmasi']; ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Pengaturan Kuota</button>
        </form>
    </div>
</div>


<?php
$mysqli->close();
include 'admin_footer.php';
?>