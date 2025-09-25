<?php
session_start();
include 'config.php';

// Cek jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil dan sanitasi data dari form
    $nama_lengkap = $mysqli->real_escape_string($_POST['nama_lengkap']);
    $jenis_kelamin = $mysqli->real_escape_string($_POST['jenis_kelamin']);
    $tempat_lahir = $mysqli->real_escape_string($_POST['tempat_lahir']);
    $tanggal_lahir = $mysqli->real_escape_string($_POST['tanggal_lahir']);
    $nisn = $mysqli->real_escape_string($_POST['nisn']);
    $asal_sekolah = $mysqli->real_escape_string($_POST['asal_sekolah']);
    $alamat = $mysqli->real_escape_string($_POST['alamat']);
    $no_hp = $mysqli->real_escape_string($_POST['no_hp']);
    $jalur_pendaftaran = $mysqli->real_escape_string($_POST['jalur_pendaftaran']);
    
    // Inisialisasi variabel jalur spesifik
    $rata_rata_rapor = NULL;
    $nama_prestasi = NULL;
    $jarak_rumah = NULL;
    $is_disabilitas = 0; // Default value, karena tidak ada input di form

    if ($jalur_pendaftaran == 'akademik') {
        $rata_rata_rapor = !empty($_POST['rata_rata_rapor']) ? $mysqli->real_escape_string($_POST['rata_rata_rapor']) : NULL;
    } elseif ($jalur_pendaftaran == 'non-akademik') {
        $nama_prestasi = !empty($_POST['nama_prestasi']) ? $mysqli->real_escape_string($_POST['nama_prestasi']) : NULL;
    } elseif ($jalur_pendaftaran == 'afirmasi') {
        $jarak_rumah = !empty($_POST['jarak_rumah']) ? intval($_POST['jarak_rumah']) : NULL;
    }

    // Generate nomor pendaftaran unik
    $nomor_pendaftaran = "PPDB" . date("Y") . strtoupper(uniqid());

    // Direktori untuk upload
    $upload_dir = "uploads/" . $nomor_pendaftaran . "/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Fungsi untuk upload file (unchanged)
    function upload_file($file_input_name, $upload_dir, $nomor_pendaftaran, $allowed_types = ['pdf', 'jpg', 'jpeg', 'png']) {
        if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] == 0) {
            $filename = basename($_FILES[$file_input_name]['name']);
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $new_filename = $file_input_name . '_' . $nomor_pendaftaran . '.' . $file_ext;
            $target_file = $upload_dir . $new_filename;

            if (!in_array($file_ext, $allowed_types)) {
                return ['error' => "Tipe file tidak diizinkan untuk: " . $filename];
            }

            if ($_FILES[$file_input_name]['size'] > 2 * 1024 * 1024) {
                return ['error' => "Ukuran file terlalu besar untuk: " . $filename];
            }

            if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $target_file)) {
                return ['filepath' => $target_file];
            } else {
                return ['error' => "Gagal mengupload file: " . $filename];
            }
        }
        return ['error' => "File tidak ditemukan atau error pada input: " . $file_input_name];
    }

    // Mulai transaksi database
    $mysqli->begin_transaction();

    try {
        // 1. Insert ke tabel calon_siswa
        // NEW SQL with new fields
        $sql_siswa = "INSERT INTO calon_siswa (nomor_pendaftaran, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, nisn, asal_sekolah, alamat, no_hp, jalur_pendaftaran, rata_rata_rapor, is_disabilitas, jarak_rumah) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt_siswa = $mysqli->prepare($sql_siswa);
        // NEW BIND with new fields (s for string, d for double/decimal, i for integer)
        $stmt_siswa->bind_param("ssssssssssdii", 
            $nomor_pendaftaran, 
            $nama_lengkap, 
            $jenis_kelamin,
            $tempat_lahir, 
            $tanggal_lahir, 
            $nisn, 
            $asal_sekolah, 
            $alamat, 
            $no_hp, 
            $jalur_pendaftaran, 
            $rata_rata_rapor,
            $is_disabilitas,
            $jarak_rumah
        );
        
        if (!$stmt_siswa->execute()) {
            throw new Exception("Gagal menyimpan data siswa: " . $stmt_siswa->error);
        }
        $calon_siswa_id = $stmt_siswa->insert_id;
        $stmt_siswa->close();

        // 2. Handle Uploads dan insert ke tabel dokumen (unchanged)
        $dokumen_wajib = ['file_kk', 'file_akta', 'file_foto'];
        foreach ($dokumen_wajib as $jenis) {
            $upload_result = upload_file($jenis, $upload_dir, $nomor_pendaftaran);
            if (isset($upload_result['error'])) throw new Exception($upload_result['error']);
            
            $sql_dok = "INSERT INTO dokumen (calon_siswa_id, jenis_dokumen, file_path) VALUES (?, ?, ?)";
            $stmt_dok = $mysqli->prepare($sql_dok);
            $jenis_db = str_replace('file_', '', $jenis);
            $stmt_dok->bind_param("iss", $calon_siswa_id, $jenis_db, $upload_result['filepath']);
            if (!$stmt_dok->execute()) throw new Exception("Gagal menyimpan dokumen: " . $stmt_dok->error);
            $stmt_dok->close();
        }

        // 3. Handle upload kondisional (unchanged logic)
        if ($jalur_pendaftaran == 'non-akademik') {
            $upload_result = upload_file('dokumen_prestasi', $upload_dir, $nomor_pendaftaran);
            if (isset($upload_result['error'])) throw new Exception($upload_result['error']);
            
            $sql_dok_prestasi = "INSERT INTO dokumen (calon_siswa_id, jenis_dokumen, file_path) VALUES (?, 'sertifikat', ?)";
            $stmt_dok_prestasi = $mysqli->prepare($sql_dok_prestasi);
            $stmt_dok_prestasi->bind_param("is", $calon_siswa_id, $upload_result['filepath']);
            if (!$stmt_dok_prestasi->execute()) throw new Exception("Gagal menyimpan dokumen prestasi.");
            $stmt_dok_prestasi->close();

            $sql_prestasi = "INSERT INTO prestasi (calon_siswa_id, jenis, nama_prestasi) VALUES (?, 'non-akademik', ?)";
            $stmt_prestasi = $mysqli->prepare($sql_prestasi);
            $stmt_prestasi->bind_param("is", $calon_siswa_id, $nama_prestasi);
            if (!$stmt_prestasi->execute()) throw new Exception("Gagal menyimpan data prestasi.");
            $stmt_prestasi->close();

        } elseif ($jalur_pendaftaran == 'afirmasi') {
            $upload_result = upload_file('dokumen_kip', $upload_dir, $nomor_pendaftaran);
            if (isset($upload_result['error'])) throw new Exception($upload_result['error']);
            
            $sql_dok_kip = "INSERT INTO dokumen (calon_siswa_id, jenis_dokumen, file_path) VALUES (?, 'kip', ?)";
            $stmt_dok_kip = $mysqli->prepare($sql_dok_kip);
            $stmt_dok_kip->bind_param("is", $calon_siswa_id, $upload_result['filepath']);
            if (!$stmt_dok_kip->execute()) throw new Exception("Gagal menyimpan dokumen KIP.");
            $stmt_dok_kip->close();
        }

        $mysqli->commit();

        $_SESSION['nomor_pendaftaran'] = $nomor_pendaftaran;
        $_SESSION['pesan_sukses'] = "Pendaftaran Anda berhasil! Mohon simpan nomor pendaftaran Anda.";

        header("Location: status.php");
        exit();

    } catch (Exception $e) {
        $mysqli->rollback();
        // Sebaiknya hapus file yang sudah terupload jika transaksi gagal
        // (implementasi rrmdir($upload_dir) akan lebih baik di sini)
        die("Terjadi kesalahan pendaftaran: " . $e->getMessage() . " Silakan coba lagi.");
    }

} else {
    header("Location: daftar.php");
    exit();
}
?>