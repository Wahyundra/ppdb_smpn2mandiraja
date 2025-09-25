<?php
// daftar.php
include 'includes/header.php';
?>

<div class="card mb-4">
    <div class="card-header">
        <h2 class="mb-0">Formulir Pendaftaran Siswa Baru</h2>
    </div>
    <div class="card-body">
        <p>Silakan isi semua data dengan benar. Kolom isian dengan tanda <span class="text-danger">*</span> wajib diisi.</p>
        <hr>
        <form id="registrationForm" action="proses_daftar.php" method="POST" enctype="multipart/form-data">
            <!-- Biodata Siswa -->
            <h4>1. Biodata Calon Siswa</h4>
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                <select class="form-select" id="jenis_kelamin" name="jenis_kelamin" required>
                    <option selected disabled value="">Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <!-- NEW FIELDS START -->
            <div class="mb-3">
                <label for="tempat_lahir" class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
            </div>
            <!-- NEW FIELDS END -->
            <div class="mb-3">
                <label for="nisn" class="form-label">NISN <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nisn" name="nisn" required>
                <div class="invalid-feedback" id="nisn-feedback">
                    NISN harus berupa angka.
                </div>
            </div>
            <div class="mb-3">
                <label for="asal_sekolah" class="form-label">Asal Sekolah <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label">Nomor HP (WhatsApp) <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="no_hp" name="no_hp" required>
            </div>

            <!-- Jalur Pendaftaran -->
            <h4 class="mt-4">2. Jalur Pendaftaran</h4>
            <div class="mb-3">
                <label for="jalur_pendaftaran" class="form-label">Pilih Jalur <span class="text-danger">*</span></label>
                <select class="form-select" id="jalur_pendaftaran" name="jalur_pendaftaran" required>
                    <option selected disabled value="">Pilih Jalur</option>
                    <option value="akademik">Prestasi Akademik</option>
                    <option value="non-akademik">Prestasi Non-Akademik</option>
                    <option value="afirmasi">Afirmasi</option>
                </select>
            </div>

            <!-- Inputan Kondisional -->
            <div id="input_akademik" class="mb-3" style="display: none;">
                <label for="rata_rata_rapor" class="form-label">Nilai Rata-rata Rapor (Semester 1-5) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" class="form-control" id="rata_rata_rapor" name="rata_rata_rapor">
            </div>

            <div id="input_non_akademik" class="mb-3" style="display: none;">
                <label for="dokumen_prestasi" class="form-label">Sertifikat Prestasi (PDF, max 2MB) <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="dokumen_prestasi" name="dokumen_prestasi">
                <label for="nama_prestasi" class="form-label mt-2">Nama Prestasi</label>
                <input type="text" class="form-control" id="nama_prestasi" name="nama_prestasi" placeholder="Contoh: Juara 1 Lomba Cerdas Cermat Tingkat Kabupaten">
            </div>

            <div id="input_afirmasi" class="mb-3" style="display: none;">
                <label for="dokumen_kip" class="form-label">Kartu Indonesia Pintar (KIP) (PDF, max 2MB) <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="dokumen_kip" name="dokumen_kip">
                <label for="jarak_rumah" class="form-label mt-2">Jarak Rumah ke Sekolah (dalam meter) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="jarak_rumah" name="jarak_rumah" placeholder="Contoh: 1500">
            </div>

            <!-- Upload Dokumen Wajib -->
            <h4 class="mt-4">3. Upload Dokumen Wajib</h4>
            <div class="mb-3">
                <label for="file_kk" class="form-label">Kartu Keluarga (PDF/JPG, max 2MB) <span class="text-danger">*</span></label>
                <input class="form-control" type="file" id="file_kk" name="file_kk" required>
            </div>
            <div class="mb-3">
                <label for="file_akta" class="form-label">Akta Kelahiran (PDF/JPG, max 2MB) <span class="text-danger">*</span></label>
                <input class="form-control" type="file" id="file_akta" name="file_akta" required>
            </div>
            <div class="mb-3">
                <label for="file_foto" class="form-label">Pas Foto 3x4 (JPG/PNG, max 2MB) <span class="text-danger">*</span></label>
                <input class="form-control" type="file" id="file_foto" name="file_foto" required>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">Daftar</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
document.getElementById('jalur_pendaftaran').addEventListener('change', function () {
    var jalur = this.value;
    document.getElementById('input_akademik').style.display = 'none';
    document.getElementById('input_non_akademik').style.display = 'none';
    document.getElementById('input_afirmasi').style.display = 'none';

    // Reset required attributes for conditional fields
    document.getElementById('rata_rata_rapor').removeAttribute('required');
    document.getElementById('dokumen_prestasi').removeAttribute('required');
    document.getElementById('nama_prestasi').removeAttribute('required');
    document.getElementById('dokumen_kip').removeAttribute('required');
    document.getElementById('jarak_rumah').removeAttribute('required');


    if (jalur === 'akademik') {
        document.getElementById('input_akademik').style.display = 'block';
        document.getElementById('rata_rata_rapor').setAttribute('required', 'required');
    } else if (jalur === 'non-akademik') {
        document.getElementById('input_non_akademik').style.display = 'block';
        document.getElementById('dokumen_prestasi').setAttribute('required', 'required');
        document.getElementById('nama_prestasi').setAttribute('required', 'required');
    } else if (jalur === 'afirmasi') {
        document.getElementById('input_afirmasi').style.display = 'block';
        document.getElementById('dokumen_kip').setAttribute('required', 'required');
        document.getElementById('jarak_rumah').setAttribute('required', 'required');
    }
});
</script>

<?php
include 'includes/footer.php';
?>