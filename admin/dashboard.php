<?php
// admin/dashboard.php
include 'admin_header.php';

// 1. Query untuk total pendaftar
$total_pendaftar_result = $mysqli->query("SELECT COUNT(*) as total FROM calon_siswa");
$total_pendaftar = $total_pendaftar_result->fetch_assoc()['total'];

// 2. Query untuk pendaftar per jalur
$jalur_result = $mysqli->query("SELECT jalur_pendaftaran, COUNT(*) as jumlah FROM calon_siswa GROUP BY jalur_pendaftaran");
$pendaftar_per_jalur = [];
while($row = $jalur_result->fetch_assoc()) {
    $pendaftar_per_jalur[$row['jalur_pendaftaran']] = $row['jumlah'];
}

// 3. Query untuk status pendaftar
$status_result = $mysqli->query("SELECT status, COUNT(*) as jumlah FROM calon_siswa GROUP BY status");
$pendaftar_per_status = [];
while($row = $status_result->fetch_assoc()) {
    $pendaftar_per_status[$row['status']] = $row['jumlah'];
}

$mysqli->close();
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3">
            <div class="card-header">Total Pendaftar</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo $total_pendaftar; ?> Siswa</h5>
                <p class="card-text">Jumlah total siswa yang telah mendaftar.</p>
            </div>
        </div>
    </div>
</div>

<h4>Statistik Pendaftar per Jalur</h4>
<div class="row">
    <div class="col-md-4">
        <div class="card bg-light mb-3">
            <div class="card-header">Jalur Akademik</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo isset($pendaftar_per_jalur['akademik']) ? $pendaftar_per_jalur['akademik'] : 0; ?> Siswa</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-light mb-3">
            <div class="card-header">Jalur Non-Akademik</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo isset($pendaftar_per_jalur['non-akademik']) ? $pendaftar_per_jalur['non-akademik'] : 0; ?> Siswa</h5>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-light mb-3">
            <div class="card-header">Jalur Afirmasi</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo isset($pendaftar_per_jalur['afirmasi']) ? $pendaftar_per_jalur['afirmasi'] : 0; ?> Siswa</h5>
            </div>
        </div>
    </div>
</div>

<h4>Statistik Status Berkas</h4>
<div class="row">
    <div class="col-md-3">
        <div class="card text-dark bg-warning mb-3">
            <div class="card-header">Menunggu Verifikasi</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo isset($pendaftar_per_status['menunggu']) ? $pendaftar_per_status['menunggu'] : 0; ?> Siswa</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-header">Diverifikasi</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo isset($pendaftar_per_status['diverifikasi']) ? $pendaftar_per_status['diverifikasi'] : 0; ?> Siswa</h5>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-header">Ditolak</div>
            <div class="card-body">
                <h5 class="card-title"><?php echo isset($pendaftar_per_status['ditolak']) ? $pendaftar_per_status['ditolak'] : 0; ?> Siswa</h5>
            </div>
        </div>
    </div>
</div>


<?php
include 'admin_footer.php';
?>