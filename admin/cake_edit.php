<?php
require_once '../config.php';

$message = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cake = (int)$_POST['id_cake'];
    $nama_cake = $conn->real_escape_string($_POST['nama_cake']);
    $kategori = $conn->real_escape_string($_POST['kategori']);
    $harga = (float)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $deskripsi = $conn->real_escape_string($_POST['deskripsi']);
    $gambar = $conn->real_escape_string($_POST['gambar']);
    
    $sql = "UPDATE produk_cake SET 
            nama_cake='$nama_cake', kategori='$kategori', harga=$harga, 
            stok=$stok, deskripsi='$deskripsi', gambar='$gambar' 
            WHERE id_cake=$id_cake";
            
    if ($conn->query($sql) === TRUE) {
        header("Location: cakes_list.php");
        exit();
    } else {
        $message = "<div style='color: red; margin-bottom: 15px;'>Error: " . $conn->error . "</div>";
    }
} else {
    $result = $conn->query("SELECT * FROM produk_cake WHERE id_cake = $id");
    if ($result->num_rows == 0) {
        die("Data tidak ditemukan.");
    }
    $row = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Cake</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .admin-nav { background-color: #333; padding: 1rem; }
        .admin-nav a { color: white; margin-right: 15px; }
    </style>
</head>
<body>
    <div class="admin-nav">
        <div class="container" style="padding: 0; display: flex; justify-content: space-between;">
            <span style="color: white; font-weight: bold;">Admin Panel</span>
            <div>
                <a href="cakes_list.php" style="color: var(--primary-color);">Kembali ke Daftar Cake</a>
            </div>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title">Edit Data Cake</h2>
        
        <div class="form-container">
            <?php echo $message; ?>
            <form action="cake_edit.php" method="POST">
                <input type="hidden" name="id_cake" value="<?php echo $row['id_cake']; ?>">
                <div class="form-group">
                    <label>Nama Cake</label>
                    <input type="text" name="nama_cake" class="form-control" value="<?php echo htmlspecialchars($row['nama_cake']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" class="form-control" value="<?php echo htmlspecialchars($row['kategori']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" value="<?php echo $row['harga']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="<?php echo $row['stok']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control"><?php echo htmlspecialchars($row['deskripsi']); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Nama File Gambar</label>
                    <input type="text" name="gambar" class="form-control" value="<?php echo htmlspecialchars($row['gambar']); ?>">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Update Cake</button>
            </form>
        </div>
    </div>
</body>
</html>
