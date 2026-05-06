<?php
// Include koneksi database
include 'koneksi.php';

// Cek apakah ada parameter id
if(!isset($_GET['id'])) {
    header('Location: tampil.php');
    exit;
}

$id = $_GET['id'];

// Ambil data jemaah berdasarkan id
$query = mysqli_query($koneksi, "SELECT * FROM jamaah WHERE id = $id");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if(!$data) {
    header('Location: tampil.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Jemaah</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 { color: #1e7e34; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 500; color: #333; }
        input, textarea {
            width: 100%; padding: 10px; border: 1px solid #ddd;
            border-radius: 5px; font-size: 14px;
        }
        textarea { height: 100px; resize: vertical; }
        .btn-group { display: flex; gap: 10px; margin-top: 20px; }
        .btn {
            padding: 10px 20px; border: none; border-radius: 5px;
            cursor: pointer; font-size: 14px; text-decoration: none;
            display: inline-block; text-align: center;
        }
        .btn-primary { background: #28a745; color: white; }
        .btn-primary:hover { background: #1e7e34; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Data Jemaah</h2>
        
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="<?php echo $data['nama']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>NIK</label>
                <input type="text" name="nik" value="<?php echo $data['nik']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required><?php echo $data['alamat']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" value="<?php echo $data['no_hp']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Jenis</label>
                <select name="jenis" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="haji" <?php echo ($data['jenis'] == 'haji') ? 'selected' : ''; ?>>Haji</option>
                    <option value="umrah" <?php echo ($data['jenis'] == 'umrah') ? 'selected' : ''; ?>>Umrah</option>
                </select>
            </div>
            
            <div class="btn-group">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="tampil.php" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>