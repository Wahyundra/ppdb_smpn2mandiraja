<?php
include 'admin_header.php';

// Cek ID pendaftar
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: pendaftar.php");
    exit;
}
$id_pendaftar = intval($_GET['id']);

// Handle form submission untuk update status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $mysqli->real_escape_string($_POST['status']);
    if (in_array($new_status, ['menunggu', 'diverifikasi', 'ditolak'])) {
        $update_sql = "UPDATE calon_siswa SET status = ? WHERE id = ?";
        $stmt = $mysqli->prepare($update_sql);
        $stmt->bind_param("si", $new_status, $id_pendaftar);
        if ($stmt->execute()) {
            echo "<div class='alert alert-success'>Status berhasil diperbarui. Halaman akan dimuat ulang dalam 2 detik.</div>";
            echo "<meta http-equiv='refresh' content='2'>";
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui status.</div>";
        }
        $stmt->close();
    }
}


// Query data pendaftar
$sql_siswa = "SELECT * FROM calon_siswa WHERE id = ?";
$stmt_siswa = $mysqli->prepare($sql_siswa);
$stmt_siswa->bind_param("i", $id_pendaftar);
$stmt_siswa->execute();
$result_siswa = $stmt_siswa->get_result();

if ($result_siswa->num_rows == 0) {
    echo "Pendaftar tidak ditemukan.";
    include 'admin_footer.php';
    exit;
}
$siswa = $result_siswa->fetch_assoc();
$stmt_siswa->close();

// Query dokumen
$sql_dokumen = "SELECT jenis_dokumen, file_path FROM dokumen WHERE calon_siswa_id = ?";
$stmt_dokumen = $mysqli->prepare($sql_dokumen);
$stmt_dokumen->bind_param("i", $id_pendaftar);
$stmt_dokumen->execute();
$result_dokumen = $stmt_dokumen->get_result();
$dokumen = [];
while($row = $result_dokumen->fetch_assoc()) {
    $dokumen[$row['jenis_dokumen']] = $row['file_path'];
}
$stmt_dokumen->close();

?>

<a href="pendaftar.php" class="btn btn-secondary mb-3"> &laquo; Kembali ke Daftar Pendaftar</a>

<div class="row">
    <!-- Kolom Informasi Siswa -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Detail Pendaftar</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>No. Pendaftaran</th><td><?php echo htmlspecialchars($siswa['nomor_pendaftaran']); ?></td></tr>
                    <tr><th>Nama</th><td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td></tr>
                    <!-- NEW FIELDS START -->
                    <tr><th>Tempat Lahir</th><td><?php echo htmlspecialchars($siswa['tempat_lahir']); ?></td></tr>
                    <tr><th>Tanggal Lahir</th><td><?php echo date('d-m-Y', strtotime($siswa['tanggal_lahir'])); ?></td></tr>
                    <!-- NEW FIELDS END -->
                    <tr><th>NISN</th><td><?php echo htmlspecialchars($siswa['nisn']); ?></td></tr>
                    <tr><th>Asal Sekolah</th><td><?php echo htmlspecialchars($siswa['asal_sekolah']); ?></td></tr>
                    <tr><th>No. HP</th><td><?php echo htmlspecialchars($siswa['no_hp']); ?></td></tr>
                    <tr><th>Alamat</th><td><?php echo nl2br(htmlspecialchars($siswa['alamat'])); ?></td></tr>
                    <tr><th>Jalur</th><td><?php echo ucfirst(htmlspecialchars($siswa['jalur_pendaftaran'])); ?></td></tr>
                    <?php if ($siswa['jalur_pendaftaran'] == 'akademik'): ?>
                    <tr><th>Rata-rata Rapor</th><td><?php echo htmlspecialchars($siswa['rata_rata_rapor']); ?></td></tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Dokumen & Aksi -->
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h4>Dokumen Terlampir</h4>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <?php if (!empty($dokumen)): ?>
                        <?php foreach($dokumen as $jenis => $path): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?php echo ucfirst(str_replace('_', ' ', $jenis)); ?>
                                <a href="../<?php echo htmlspecialchars($path); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Dokumen</a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="list-group-item">Tidak ada dokumen yang diunggah.</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Verifikasi Berkas</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="verifikasi.php?id=<?php echo $id_pendaftar; ?>">
                    <div class="mb-3">
                        <label for="status" class="form-label">Ubah Status Berkas</label>
                        <select name="status" id="status" class="form-select">
                            <option value="menunggu" <?php if($siswa['status'] == 'menunggu') echo 'selected'; ?>>Menunggu</option>
                            <option value="diverifikasi" <?php if($siswa['status'] == 'diverifikasi') echo 'selected'; ?>>Diverifikasi (Lolos)</option>
                            <option value="ditolak" <?php if($siswa['status'] == 'ditolak') echo 'selected'; ?>>Ditolak (Berkas Tidak Lengkap)</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="btn btn-success">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>


<?php
$mysqli->close();
include 'admin_footer.php';
?>