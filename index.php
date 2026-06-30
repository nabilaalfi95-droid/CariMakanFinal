<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anti-Gravity Cake Online</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <nav class="navbar">
            <div class="logo">Anti-Gravity Cake</div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="cakes.php">Daftar Cake</a></li>
                <li><a href="order.php">Pesan Sekarang</a></li>
                <li><a href="admin/cakes_list.php">Admin Panel</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">
            <h1>Keajaiban dalam Setiap Gigitan</h1>
            <p>Selamat datang di Anti-Gravity Cake Online. Kami menyajikan kue dengan desain melayang yang memukau dan rasa yang tak terlupakan. Cocok untuk semua momen spesial Anda.</p>
            <a href="cakes.php" class="btn btn-primary">Lihat Koleksi Kami</a>
        </div>
    </section>

    <section class="container" id="tentang-kami">
        <h2 class="section-title">Tentang Kami</h2>
        <div style="text-align: center; max-width: 800px; margin: 0 auto; background: var(--card-bg); padding: 2rem; border-radius: var(--border-radius); box-shadow: var(--shadow);">
            <p style="margin-bottom: 1.5rem;">
                Toko Anti-Gravity Cake didirikan dengan semangat untuk memberikan kejutan pada setiap perayaan. 
                Kami mengkhususkan diri dalam membuat kue dengan desain ilusi optik "melawan gravitasi" yang dikerjakan oleh baker profesional dengan bahan-bahan premium.
            </p>
            <h3 style="color: var(--accent-color); margin-bottom: 1rem;">Hubungi Kami</h3>
            <ul style="line-height: 2;">
                <li><strong>Alamat:</strong> Jl. Manis Buatan No. 99, Jakarta Selatan</li>
                <li><strong>WhatsApp:</strong> 0812-3456-7890</li>
                <li><strong>Email:</strong> order@antigravitycake.com</li>
                <li><strong>Instagram:</strong> @antigravitycake.id</li>
            </ul>
        </div>
    </section>

    <footer>
        <p>&copy; 2023 Anti-Gravity Cake Online. Tugas Basis Data dan Pemrograman Web.</p>
    </footer>

</body>
</html>
