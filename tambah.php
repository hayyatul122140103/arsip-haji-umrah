<?php
session_start();

if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data - Sistem Manajemen Arsip</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        
        .sidebar {
            width: 250px; background: #1e7e34; color: white; height: 100vh; 
            position: fixed; left: 0; top: 0; padding: 20px 0;
        }
        .sidebar .logo-area { text-align: center; padding: 0 20px 30px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .logo-area img { width: 60px; margin-bottom: 10px; }
        .sidebar .menu { list-style: none; margin-top: 20px; }
        .sidebar .menu li a {
            display: block; padding: 15px 20px; color: white; text-decoration: none; transition: 0.3s;
        }
        .sidebar .menu li a:hover, .sidebar .menu li a.active { background: rgba(255,255,255,0.1); border-left: 4px solid white; }
        
        .main-content { margin-left: 250px; padding: 30px; }
        .header {
            background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px;
            display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header h1 { color: #1e7e34; font-size: 24px; }
        .btn-back {
            background: #6c757d; color: white; padding: 10px 20px; border-radius: 5px; 
            text-decoration: none; font-size: 14px; transition: 0.3s;
        }
        .btn-back:hover { background: #5a6268; }
        
        .form-card {
            background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            max-width: 800px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #333; }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;
        }
        .form-group input:focus { border-color: #28a745; outline: none; }
        .form-group small { color: #666; font-size: 12px; }
        
        .btn-submit {
            background: #28a745; color: white; padding: 12px 30px; border: none; border-radius: 5px;
            font-size: 16px; cursor: pointer; font-weight: bold; transition: 0.3s;
        }
        .btn-submit:hover { background: #1e7e34; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo-area">
            <img src="assets/images/logo.png" alt="Logo">
            <h3>Kemenhaj</h3>
            <p style="font-size:12px; opacity:0.8;">Kota Bukittinggi</p>
        </div>
        <ul class="menu">
            <li><a href="tampil.php">Dashboard</a></li>
            <li><a href="tambah.php" class="active">Tambah Data</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <h1>Tambah Data Jamaah</h1>
            <a href="tampil.php" class="btn-back">Kembali</a>
        </div>

        <div class="form-card">
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap jemaah" required>
                </div>

                <div class="form-group">
                    <label>NIK (Nomor Induk Kependudukan)</label>
                    <input type="text" name="nik" placeholder="Contoh: 130607..." maxlength="16" required>
                </div>

                <div class="form-group">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap..." required></textarea>
                </div>

                <div class="form-group">
                    <label>No HP / WhatsApp</label>
                    <input type="text" name="no_hp" placeholder="Contoh: 0812..." required>
                </div>

                <div class="form-group">
                    <label>Jenis Layanan</label>
                    <select name="jenis" required>
                        <option value="" disabled selected>-- Pilih Jenis Layanan --</option>
                        <option value="haji">Haji</option>
                        <option value="umrah">Umrah</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Upload Dokumen Pendukung (PDF/JPG)</label>
                    <input type="file" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" required>
                    <small>Format file yang diizinkan: PDF, JPG, atau PNG. Maksimal ukuran: 2MB.</small>
                </div>

                <button type="submit" class="btn-submit">Simpan Data</button>
            </form>
        </div>
    </div>
</body>
</html>