--
-- Database: `ppdbonline`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_users`
--
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data untuk tabel `admin_users`
-- (Password default adalah 'admin123')
--
INSERT INTO `admin_users` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$10$I/h.h2LgACFh2a/aIu5d5.M.s2w9Kz9w8v.C/Y8C/Y8C/Y8C/Y8C', 'Administrator');


-- --------------------------------------------------------

--
-- Struktur dari tabel `calon_siswa`
--
CREATE TABLE `calon_siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_pendaftaran` varchar(20) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `nisn` varchar(20) NOT NULL,
  `asal_sekolah` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `no_hp` varchar(15) NOT NULL,
  `jalur_pendaftaran` enum('akademik','non-akademik','afirmasi') NOT NULL,
  `rata_rata_rapor` decimal(5,2) DEFAULT NULL,
  `is_disabilitas` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 jika disabilitas, 0 jika tidak',
  `jarak_rumah` int(11) DEFAULT NULL COMMENT 'Jarak rumah ke sekolah dalam meter',
  `status` enum('menunggu','diverifikasi','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `nomor_pendaftaran` (`nomor_pendaftaran`),
  UNIQUE KEY `nisn` (`nisn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `dokumen`
--
CREATE TABLE `dokumen` (
  `id_dokumen` int(11) NOT NULL AUTO_INCREMENT,
  `calon_siswa_id` int(11) NOT NULL,
  `jenis_dokumen` enum('rapor','sertifikat','kip','foto','kk','akta_lahir') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `status_verifikasi` enum('belum','valid','tidak_valid') NOT NULL DEFAULT 'belum',
  PRIMARY KEY (`id_dokumen`),
  KEY `calon_siswa_id` (`calon_siswa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `prestasi`
--
CREATE TABLE `prestasi` (
  `id_prestasi` int(11) NOT NULL AUTO_INCREMENT,
  `calon_siswa_id` int(11) NOT NULL,
  `jenis` enum('akademik','non-akademik') NOT NULL,
  `nama_prestasi` varchar(255) NOT NULL,
  `tingkat` enum('kabupaten','provinsi','nasional','internasional') NOT NULL,
  `juara` varchar(50) NOT NULL,
  `skor_prestasi` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_prestasi`),
  KEY `calon_siswa_id` (`calon_siswa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kuota`
--
CREATE TABLE `kuota` (
  `id_kuota` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_ajaran` varchar(10) NOT NULL,
  `jalur` enum('akademik','non-akademik','afirmasi') NOT NULL,
  `jumlah_kuota` int(11) NOT NULL,
  PRIMARY KEY (`id_kuota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struktur dari tabel `seleksi`
--
CREATE TABLE `seleksi` (
  `id_seleksi` int(11) NOT NULL AUTO_INCREMENT,
  `calon_siswa_id` int(11) NOT NULL,
  `skor_total` decimal(8,2) NOT NULL,
  `ranking` int(11) DEFAULT NULL,
  `hasil` enum('diterima','ditolak','cadangan') DEFAULT NULL,
  PRIMARY KEY (`id_seleksi`),
  KEY `calon_siswa_id` (`calon_siswa_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


--
-- Constraints for dumped tables
--

--
-- Constraints for table `dokumen`
--
ALTER TABLE `dokumen`
  ADD CONSTRAINT `dokumen_ibfk_1` FOREIGN KEY (`calon_siswa_id`) REFERENCES `calon_siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `prestasi`
--
ALTER TABLE `prestasi`
  ADD CONSTRAINT `prestasi_ibfk_1` FOREIGN KEY (`calon_siswa_id`) REFERENCES `calon_siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `seleksi`
--
ALTER TABLE `seleksi`
  ADD CONSTRAINT `seleksi_ibfk_1` FOREIGN KEY (`calon_siswa_id`) REFERENCES `calon_siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
