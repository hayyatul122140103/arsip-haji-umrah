<?php
// Include koneksi database
include 'koneksi.php';

// Cek apakah ada parameter id
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Ambil data file_dokumen untuk dihapus
    $query = mysqli_query($koneksi, "SELECT file_dokumen FROM jamaah WHERE id = $id");
    $data = mysqli_fetch_assoc($query);
    
    // Hapus file dokumen jika ada
    if($data && file_exists('upload/' . $data['file_dokumen'])) {
        unlink('upload/' . $data['file_dokumen']);
    }
    
    // Hapus data dari database
    $delete = mysqli_query($koneksi, "DELETE FROM jamaah WHERE id = $id");
    
    if($delete) {
        header('Location: tampil.php?msg=deleted');
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
} else {
    header('Location: tampil.php');
}
?>