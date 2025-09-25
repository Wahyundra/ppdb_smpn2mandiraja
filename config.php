<?php
/*
File: config.php
Deskripsi: Konfigurasi koneksi database dan pengaturan dasar aplikasi.
*/

// Pengaturan Database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'ppdbonline');

// Membuat koneksi ke database
$mysqli = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD);

// Cek koneksi awal tanpa memilih DB
if($mysqli->connect_error){
    die("ERROR: Gagal terhubung ke MySQL. " . $mysqli->connect_error);
}

// Membuat database jika belum ada
$sql_create_db = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if (!$mysqli->query($sql_create_db)) {
    die("ERROR: Gagal membuat database. " . $mysqli->error);
}

// Memilih database
$mysqli->select_db(DB_NAME);

// Cek koneksi setelah memilih DB
if($mysqli->error){
    die("ERROR: Tidak dapat memilih database. " . $mysqli->error);
}

// Pengaturan lainnya bisa ditambahkan di sini
// Misalnya: define('BASE_URL', 'http://localhost/ppdbonline/');

?>