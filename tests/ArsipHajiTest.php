<?php

use PHPUnit\Framework\TestCase;

class ArsipHajiTest extends TestCase
{
    private $koneksi;

    // Jalankan sebelum setiap test
    protected function setUp(): void
    {
        $host = "localhost";
        $user = "root";
        $pass = "";
        $db   = "db_arsip_haji";
        $this->koneksi = mysqli_connect($host, $user, $pass, $db);
    }

    // Jalankan setelah setiap test
    protected function tearDown(): void
    {
        if ($this->koneksi) {
            mysqli_close($this->koneksi);
        }
    }

    // =============================================
    // MODUL 1: proses_login.php
    // =============================================

    // Jalur 1: Login dengan kredensial VALID
    public function testLoginValid()
    {
        $username = "admin";
        $password = "123";

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM admin WHERE username='$username' AND password='$password'"
        );
        $cek = mysqli_num_rows($data);

        $this->assertGreaterThan(0, $cek, "Login dengan kredensial valid harus berhasil.");
    }

    // Jalur 2: Login dengan kredensial TIDAK VALID
    public function testLoginTidakValid()
    {
        $username = "admin";
        $password = "passwordsalah";

        $data = mysqli_query(
            $this->koneksi,
            "SELECT * FROM admin WHERE username='$username' AND password='$password'"
        );
        $cek = mysqli_num_rows($data);

        $this->assertEquals(0, $cek, "Login dengan kredensial tidak valid harus gagal.");
    }

    // =============================================
    // MODUL 2: proses_tambah.php
    // =============================================

    // Jalur 1: Ekstensi file DIIZINKAN
    public function testEkstensiFileValid()
    {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
        $file_name   = "dokumen_test.pdf";
        $ext         = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $this->assertContains($ext, $allowed_ext, "Ekstensi PDF harus diizinkan.");
    }

    // Jalur 2: Ekstensi file TIDAK DIIZINKAN
    public function testEkstensiFileTidakValid()
    {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
        $file_name   = "dokumen_test.exe";
        $ext         = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $this->assertNotContains($ext, $allowed_ext, "Ekstensi EXE tidak boleh diizinkan.");
    }

    // Jalur 3: Ukuran file di BAWAH batas (valid)
    public function testUkuranFileDibawahBatas()
    {
        $file_size   = 1500000; // 1.5MB
        $batas       = 2000000; // 2MB

        $this->assertLessThan($batas, $file_size, "File 1.5MB harus lolos validasi ukuran.");
    }

    // Jalur 4: Ukuran file MELEBIHI batas
    public function testUkuranFileMelebihiBatas()
    {
        $file_size   = 3000000; // 3MB
        $batas       = 2000000; // 2MB

        $this->assertGreaterThanOrEqual($batas, $file_size, "File 3MB harus ditolak karena melebihi batas.");
    }

    // Jalur 5: INSERT data jemaah ke database BERHASIL
    public function testInsertDataJemaahBerhasil()
    {
        $nama         = "Test Jemaah PHPUnit";
        $nik          = "9999999999";
        $alamat       = "Alamat Test";
        $no_hp        = "08000000000";
        $jenis        = "haji";
        $file_dokumen = "test_file.pdf";

        $query = "INSERT INTO jamaah (nama, nik, alamat, no_hp, jenis, file_dokumen)
                  VALUES ('$nama', '$nik', '$alamat', '$no_hp', '$jenis', '$file_dokumen')";

        $result = mysqli_query($this->koneksi, $query);

        $this->assertTrue($result, "INSERT data jemaah harus berhasil.");

        // Hapus data test setelah selesai
        mysqli_query($this->koneksi, "DELETE FROM jamaah WHERE nik = '9999999999'");
    }

    // =============================================
    // MODUL 3: proses_edit.php
    // =============================================

    // Jalur 1: UPDATE data jemaah BERHASIL
    public function testUpdateDataJemaahBerhasil()
    {
        // Insert dulu data dummy untuk di-edit
        mysqli_query(
            $this->koneksi,
            "INSERT INTO jamaah (nama, nik, alamat, no_hp, jenis, file_dokumen)
             VALUES ('Edit Test', '8888888888', 'Alamat Lama', '08111111111', 'haji', 'lama.pdf')"
        );

        $id     = mysqli_insert_id($this->koneksi);
        $nama   = mysqli_real_escape_string($this->koneksi, "Edit Test Baru");
        $nik    = mysqli_real_escape_string($this->koneksi, "8888888888");
        $alamat = mysqli_real_escape_string($this->koneksi, "Alamat Baru");
        $no_hp  = mysqli_real_escape_string($this->koneksi, "08222222222");
        $jenis  = mysqli_real_escape_string($this->koneksi, "umrah");

        $query = "UPDATE jamaah SET
                    nama    = '$nama',
                    nik     = '$nik',
                    alamat  = '$alamat',
                    no_hp   = '$no_hp',
                    jenis   = '$jenis'
                  WHERE id = $id";

        $result = mysqli_query($this->koneksi, $query);

        $this->assertTrue($result, "UPDATE data jemaah harus berhasil.");

        // Verifikasi data benar-benar berubah
        $cek  = mysqli_query($this->koneksi, "SELECT * FROM jamaah WHERE id = $id");
        $data = mysqli_fetch_assoc($cek);

        $this->assertEquals("Edit Test Baru", $data['nama'], "Nama harus berubah setelah UPDATE.");
        $this->assertEquals("umrah", $data['jenis'], "Jenis harus berubah menjadi umrah.");

        // Hapus data test
        mysqli_query($this->koneksi, "DELETE FROM jamaah WHERE id = $id");
    }

    // Jalur 2: UPDATE dengan ID yang TIDAK ADA
    public function testUpdateDataJemaahIdTidakAda()
    {
        $id    = 999999;
        $nama  = "Tidak Ada";
        $query = "UPDATE jamaah SET nama='$nama' WHERE id = $id";

        $result        = mysqli_query($this->koneksi, $query);
        $affected_rows = mysqli_affected_rows($this->koneksi);

        $this->assertTrue($result, "Query harus tetap berhasil dijalankan.");
        $this->assertEquals(0, $affected_rows, "Tidak ada baris yang berubah jika ID tidak ada.");
    }

    // =============================================
    // MODUL 4: hapus.php
    // =============================================

    // Jalur 1: DELETE data jemaah BERHASIL
    public function testHapusDataJemaahBerhasil()
    {
        // Insert dulu data dummy untuk dihapus
        mysqli_query(
            $this->koneksi,
            "INSERT INTO jamaah (nama, nik, alamat, no_hp, jenis, file_dokumen)
             VALUES ('Hapus Test', '7777777777', 'Alamat Hapus', '08333333333', 'haji', 'hapus.pdf')"
        );

        $id = mysqli_insert_id($this->koneksi);

        $result        = mysqli_query($this->koneksi, "DELETE FROM jamaah WHERE id = $id");
        $affected_rows = mysqli_affected_rows($this->koneksi);

        $this->assertTrue($result, "DELETE harus berhasil dijalankan.");
        $this->assertEquals(1, $affected_rows, "Tepat 1 baris harus terhapus.");

        // Verifikasi data benar-benar terhapus
        $cek  = mysqli_query($this->koneksi, "SELECT * FROM jamaah WHERE id = $id");
        $this->assertEquals(0, mysqli_num_rows($cek), "Data harus sudah tidak ada setelah dihapus.");
    }

    // Jalur 2: DELETE dengan ID yang TIDAK ADA
    public function testHapusDataJemaahIdTidakAda()
    {
        $id            = 999999;
        $result        = mysqli_query($this->koneksi, "DELETE FROM jamaah WHERE id = $id");
        $affected_rows = mysqli_affected_rows($this->koneksi);

        $this->assertTrue($result, "Query DELETE harus tetap berhasil dijalankan.");
        $this->assertEquals(0, $affected_rows, "Tidak ada baris terhapus jika ID tidak ada.");
    }

    // Jalur 3: Cek keberadaan FILE sebelum dihapus
    public function testCekKeberadaanFile()
    {
        // Buat file dummy sementara
        $upload_path = __DIR__ . '/../upload/test_dummy.pdf';

        if (!is_dir(__DIR__ . '/../upload')) {
            mkdir(__DIR__ . '/../upload', 0777, true);
        }

        file_put_contents($upload_path, "dummy content");

        $this->assertFileExists($upload_path, "File dummy harus ada sebelum dihapus.");

        // Hapus file
        unlink($upload_path);

        $this->assertFileDoesNotExist($upload_path, "File harus sudah tidak ada setelah dihapus.");
    }
}
