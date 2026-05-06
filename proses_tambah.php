<?php
session_start();
include 'koneksi.php';

// Cek login
if(!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);

    // Proses Upload File
    $file_name = $_FILES['file_dokumen']['name'];
    $file_tmp = $_FILES['file_dokumen']['tmp_name'];
    $file_size = $_FILES['file_dokumen']['size'];
    $file_error = $_FILES['file_dokumen']['error'];

    // Izinkan format tertentu
    $allowed_ext = ['jpg', 'jpeg', 'png', 'pdf'];
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (in_array($ext, $allowed_ext)) {
        if ($file_error === 0) {
            if ($file_size < 2000000) { // Maksimal 2MB
                // Ganti nama file agar unik (timestamp_namafile)
                $new_file_name = time() . '_' . $file_name;
                $upload_path = 'upload/' . $new_file_name;

                // Cek apakah folder upload ada
                if (!is_dir('upload')) {
                    mkdir('upload', 0777, true);
                }

                // Pindahkan file
                if (move_uploaded_file($file_tmp, $upload_path)) {
                    // Masukkan ke database
                    $query = "INSERT INTO jamaah (nama, nik, alamat, no_hp, jenis, file_dokumen) 
                              VALUES ('$nama', '$nik', '$alamat', '$no_hp', '$jenis', '$new_file_name')";
                    
                    if (mysqli_query($koneksi, $query)) {
                        echo "<script>alert('Data berhasil disimpan!'); window.location='tampil.php';</script>";
                    } else {
                        echo "Error: " . mysqli_error($koneksi);
                    }
                } else {
                    echo "<script>alert('Gagal mengupload file!'); window.history.back();</script>";
                }
            } else {
                echo "<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); window.history.back();</script>";
            }
        } else {
            echo "<script>alert('Terjadi kesalahan saat upload!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Format file tidak diizinkan!'); window.history.back();</script>";
    }
} else {
    header('Location: tambah.php');
}
?>