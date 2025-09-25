<?php
// index.php
// Halaman utama aplikasi PPDB
include 'includes/header.php';
include 'config.php'; // Untuk nanti jika perlu query data kuota
?>

<div class="p-5 mb-4 rounded-3 text-white" style="background-image: url('assets/img/gerbang.png'); background-size: cover; background-position: center; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.5); border-radius: .3rem;"></div>
    <div class="container-fluid py-5" style="position: relative; z-index: 1;">
        <h1 class="display-5 fw-bold">Selamat Datang di PPDB Online</h1>
        <p class="col-md-8 fs-4">Penerimaan Peserta Didik Baru SMP Negeri 2 Mandiraja Tahun Ajaran 2025/2026. Silakan baca informasi di bawah ini sebelum melakukan pendaftaran.</p>
        <a href="daftar.php" class="btn btn-primary btn-lg" type="button">Daftar Sekarang</a>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card h-100">
            <div class="card-header fw-bold">
                Jadwal Penting
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Pendaftaran: 1 - 15 Juli 2025</li>
                    <li class="list-group-item">Verifikasi Berkas: 1 - 17 Juli 2025</li>
                    <li class="list-group-item">Pengumuman Hasil: 20 Juli 2025</li>
                    <li class="list-group-item">Daftar Ulang: 21 - 23 Juli 2025</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card h-100">
            <div class="card-header fw-bold">
                Jalur Pendaftaran
            </div>
            <div class="card-body">
                <p>Kami membuka tiga jalur pendaftaran:</p>
                <ul>
                    <li><strong>Prestasi Akademik</strong></li>
                    <li><strong>Prestasi Non-Akademik</strong></li>
                    <li><strong>Afirmasi (KIP)</strong></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card h-100">
            <div class="card-header fw-bold">
                Persyaratan Umum
            </div>
            <div class="card-body">
                 <p>Siapkan dokumen-dokumen berikut:</p>
                <ul>
                    <li>Kartu Keluarga (KK)</li>
                    <li>Akta Kelahiran</li>
                    <li>Pas Foto 3x4</li>
                    <li>Dokumen jalur pilihan</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4 animate-on-scroll">
        <div class="card text-white bg-primary h-100 shadow">
            <div class="card-header fw-bold">Siap Mendaftar?</div>
            <div class="card-body d-flex flex-column text-center">
                <p class="card-text mb-4">Klik tombol di bawah ini untuk memulai proses pendaftaran siswa baru.</p>
                <a href="daftar.php" class="btn btn-light mt-auto"><strong>Daftar Sekarang</strong></a>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>