<?php
session_start();
include 'includes/header.php';
include 'config.php';

$nomor_pendaftaran_session = isset($_SESSION['nomor_pendaftaran']) ? $_SESSION['nomor_pendaftaran'] : '';
$pesan_sukses = isset($_SESSION['pesan_sukses']) ? $_SESSION['pesan_sukses'] : '';

// Hapus session setelah ditampilkan agar tidak muncul lagi saat refresh
unset($_SESSION['nomor_pendaftaran']);
unset($_SESSION['pesan_sukses']);

$status_pendaftaran = null;
$error_message = '';
$nomor_pendaftaran_input = '';

// Cek jika ada input dari form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nomor_pendaftaran_input = $mysqli->real_escape_string($_POST['nomor_pendaftaran']);
    if (!empty($nomor_pendaftaran_input)) {
        $sql = "SELECT * FROM calon_siswa WHERE nomor_pendaftaran = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $nomor_pendaftaran_input);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $status_pendaftaran = $result->fetch_assoc();
        } else {
            $error_message = "Nomor pendaftaran tidak ditemukan.";
        }
        $stmt->close();
    } else {
        $error_message = "Silakan masukkan nomor pendaftaran Anda.";
    }
} elseif (!empty($nomor_pendaftaran_session)) {
    // Jika baru selesai daftar, langsung tampilkan statusnya
    $nomor_pendaftaran_input = $nomor_pendaftaran_session;
     $sql = "SELECT * FROM calon_siswa WHERE nomor_pendaftaran = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("s", $nomor_pendaftaran_input);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $status_pendaftaran = $result->fetch_assoc();
    }
}

?>

<h2>Cek Status Pendaftaran</h2>
<p>Masukkan nomor pendaftaran Anda untuk melihat status verifikasi dan kelulusan.</p>

<?php if ($pesan_sukses): ?>
<div class="alert alert-success">
    <strong><?php echo $pesan_sukses; ?></strong>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="status.php" method="POST">
            <div class="mb-3">
                <label for="nomor_pendaftaran" class="form-label">Nomor Pendaftaran</label>
                <input type="text" class="form-control" id="nomor_pendaftaran" name="nomor_pendaftaran" value="<?php echo htmlspecialchars($nomor_pendaftaran_input); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Cek Status</button>
        </form>
    </div>
</div>

<?php if ($error_message): ?>
<div class="alert alert-danger mt-4">
    <?php echo $error_message; ?>
</div>
<?php endif; ?>


<?php if ($status_pendaftaran): ?>
<div class="card mt-4">
    <div class="card-header">
        <h4>Hasil Pengecekan</h4>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200px">Nomor Pendaftaran</th>
                <td><?php echo htmlspecialchars($status_pendaftaran['nomor_pendaftaran']); ?></td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td><?php echo htmlspecialchars($status_pendaftaran['nama_lengkap']); ?></td>
            </tr>
            <tr>
                <th>NISN</th>
                <td><?php echo htmlspecialchars($status_pendaftaran['nisn']); ?></td>
            </tr>
            <tr>
                <th>Jalur Pendaftaran</th>
                <td><?php echo ucfirst(htmlspecialchars($status_pendaftaran['jalur_pendaftaran'])); ?></td>
            </tr>
            <tr>
                <th>Status Berkas</th>
                <td>
                    <?php 
                        $status = $status_pendaftaran['status'];
                        $badge_class = 'bg-secondary';
                        if ($status == 'diverifikasi') $badge_class = 'bg-success';
                        if ($status == 'ditolak') $badge_class = 'bg-danger';
                        if ($status == 'menunggu') $badge_class = 'bg-warning text-dark';
                    ?>
                    <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst(htmlspecialchars($status)); ?></span>
                </td>
            </tr>
             <tr>
                <th>Hasil Seleksi Akhir</th>
                <td>
                    <?php 
                        // Logika ini akan berfungsi setelah admin memproses seleksi
                        $hasil_seleksi = 'Belum Diumumkan'; // Default
                        $badge_hasil = 'bg-info text-dark';
                        // Nanti akan di-query dari tabel `seleksi`
                    ?>
                     <span class="badge <?php echo $badge_hasil; ?>"><?php echo $hasil_seleksi; ?></span>
                </td>
            </tr>
        </table>
    </div>
</div>
<?php endif; ?>


<?php
include 'includes/footer.php';
?>