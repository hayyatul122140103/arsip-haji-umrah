<?php
include 'koneksi.php';

if(isset($_POST['id'])) {
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $jenis = mysqli_real_escape_string($koneksi, $_POST['jenis']);
    
    $query = "UPDATE jamaah SET 
              nama = '$nama',
              nik = '$nik',
              alamat = '$alamat',
              no_hp = '$no_hp',
              jenis = '$jenis'
              WHERE id = $id";
    
    if(mysqli_query($koneksi, $query)) {
        header('Location: tampil.php?msg=success');
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header('Location: tampil.php');
}
?>