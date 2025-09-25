<?php
// admin/admin_header.php
session_start();
// Jika tidak ada session admin, redirect ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}
include '../config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - PPDB Online</title>
    <link rel="icon" href="assets/img/logoesperoma.png">
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100" style="padding-top: 70px;">
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow py-2 fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Admin SMPN 2 Mandiraja</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar" aria-controls="adminNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pendaftar.php">Manajemen Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kuota.php">Pengaturan Kuota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="ranking.php">Jurnal Ranking</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="navbar-text me-3">
                            Selamat datang, <?php echo $_SESSION['admin_username']; ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-danger" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main class="container mt-4 flex-grow-1">