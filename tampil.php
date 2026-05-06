<?php
session_start();

if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM jamaah ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Arsip</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        
        /* Sidebar */
        .sidebar {
            width: 250px; background: #1e7e34; color: white; height: 100vh; 
            position: fixed; left: 0; top: 0; padding: 20px 0;
        }
        .sidebar .logo-area { text-align: center; padding: 0 20px 30px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar .logo-area img { width: 60px; margin-bottom: 10px; }
        .sidebar .menu { list-style: none; margin-top: 20px; }
        .sidebar .menu li a {
            display: block; padding: 15px 20px; color: white; text-decoration: none; 
            transition: 0.3s; font-size: 14px;
        }
        .sidebar .menu li a:hover, .sidebar .menu li a.active { background: rgba(255,255,255,0.1); border-left: 4px solid white; }
        
        /* Content */
        .main-content { margin-left: 250px; padding: 30px; }
        .header {
            background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px;
            display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .header h1 { color: #1e7e34; font-size: 24px; }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .btn-logout {
            background: #dc3545; color: white; padding: 8px 20px; border: none; border-radius: 5px; 
            text-decoration: none; font-size: 14px; transition: 0.3s;
        }
        .btn-logout:hover { background: #c82333; }
        
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .card h2 { color: #333; margin-bottom: 20px; font-size: 20px; }
        
        .btn-add {
            background: #28a745; color: white; padding: 10px 20px; border-radius: 5px; 
            text-decoration: none; display: inline-block; margin-bottom: 20px; font-size: 14px;
        }
        .btn-add:hover { background: #1e7e34; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; font-size: 14px; }
        th { background: #1e7e34; color: white; }
        tr:hover { background: #f8f9fa; }
        
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; color: white; font-weight: bold; }
        .bg-haji { background: #28a745; }
        .bg-umrah { background: #17a2b8; }
        
        .btn-action { padding: 5px 10px; border-radius: 3px; color: white; text-decoration: none; font-size: 12px; }
        .btn-edit { background: #ffc107; color: #333; }
        .btn-delete { background: #dc3545; }
        .btn-view { background: #17a2b8; }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-area">
            <img src="assets/images/logo.png" alt="Logo">
            <h3>Kemenhaj</h3>
            <p style="font-size:12px; opacity:0.8;">Kota Bukittinggi</p>
        </div>
        <ul class="menu">
            <li><a href="tampil.php" class="active"> Dashboard</a></li>
            <li><a href="tambah.php"> Tambah Data</a></li>
            <li><a href="logout.php"> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Data Jemaah Haji & Umrah</h1>
            <div class="user-info">
                <span>Halo, <?php echo $_SESSION['nama_lengkap']; ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>

        <div class="card">
            <a href="tambah.php" class="btn-add">+ Tambah Data Jemaah</a>
            
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIK</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Jenis</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while($data = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $data['nama']; ?></td>
                            <td><?php echo $data['nik']; ?></td>
                            <td><?php echo substr($data['alamat'], 0, 30); ?>...</td>
                            <td><?php echo $data['no_hp']; ?></td>
                            <td>
                                <span class="badge <?php echo ($data['jenis'] == 'haji') ? 'bg-haji' : 'bg-umrah'; ?>">
                                    <?php echo ucfirst($data['jenis']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn-action btn-edit">Edit</a>
                                <a href="hapus.php?id=<?php echo $data['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Yakin hapus data?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>