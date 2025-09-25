<?php
include 'admin_header.php';

// Logika Filter
$filter_jalur = isset($_GET['jalur']) ? $mysqli->real_escape_string($_GET['jalur']) : '';
$filter_status = isset($_GET['status']) ? $mysqli->real_escape_string($_GET['status']) : '';

$sql = "SELECT id, nomor_pendaftaran, nama_lengkap, asal_sekolah, jalur_pendaftaran, status FROM calon_siswa";
$where_clauses = [];
if (!empty($filter_jalur)) {
    $where_clauses[] = "jalur_pendaftaran = '$filter_jalur'";
}
if (!empty($filter_status)) {
    $where_clauses[] = "status = '$filter_status'";
}
if (count($where_clauses) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}
$sql .= " ORDER BY tanggal_daftar DESC";

$result = $mysqli->query($sql);
?>

<h1 class="h2">Manajemen Pendaftar</h1>
<p>Berikut adalah daftar semua calon siswa yang telah mendaftar.</p>

<!-- Form Filter -->
<div class="card mb-4">
    <div class="card-header">Filter Pendaftar</div>
    <div class="card-body">
        <form action="pendaftar.php" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="jalur" class="form-label">Jalur Pendaftaran</label>
                <select name="jalur" id="jalur" class="form-select">
                    <option value="">Semua Jalur</option>
                    <option value="akademik" <?php if($filter_jalur == 'akademik') echo 'selected'; ?>>Akademik</option>
                    <option value="non-akademik" <?php if($filter_jalur == 'non-akademik') echo 'selected'; ?>>Non-Akademik</option>
                    <option value="afirmasi" <?php if($filter_jalur == 'afirmasi') echo 'selected'; ?>>Afirmasi</option>
                </select>
            </div>
            <div class="col-md-4">
                <label for="status" class="form-label">Status Berkas</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menunggu" <?php if($filter_status == 'menunggu') echo 'selected'; ?>>Menunggu</option>
                    <option value="diverifikasi" <?php if($filter_status == 'diverifikasi') echo 'selected'; ?>>Diverifikasi</option>
                    <option value="ditolak" <?php if($filter_status == 'ditolak') echo 'selected'; ?>>Ditolak</option>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="pendaftar.php" class="btn btn-secondary ms-2">Reset</a>
            </div>
        </form>
    </div>
</div>


<div class="table-responsive">
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>No. Pendaftaran</th>
                <th>Nama Lengkap</th>
                <th>Asal Sekolah</th>
                <th>Jalur</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['nomor_pendaftaran']); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                        <td><?php echo htmlspecialchars($row['asal_sekolah']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($row['jalur_pendaftaran'])); ?></td>
                        <td>
                            <?php 
                                $status = $row['status'];
                                $badge_class = 'bg-secondary';
                                if ($status == 'diverifikasi') $badge_class = 'bg-success';
                                if ($status == 'ditolak') $badge_class = 'bg-danger';
                                if ($status == 'menunggu') $badge_class = 'bg-warning text-dark';
                            ?>
                            <span class="badge <?php echo $badge_class; ?>"><?php echo ucfirst(htmlspecialchars($status)); ?></span>
                        </td>
                        <td>
                            <a href="verifikasi.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">Detail & Verifikasi</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data pendaftar yang cocok dengan filter.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
$mysqli->close();
include 'admin_footer.php';
?>