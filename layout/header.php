<?php
$halaman_aktif = basename($_SERVER['PHP_SELF']);
$judul_halaman = isset($judul_halaman) ? $judul_halaman : 'Museum Nasional Indonesia';
$keyword_header = isset($_GET['q']) ? $_GET['q'] : '';
$user_login = isset($_SESSION['login_user']) ? $_SESSION['login_user'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($judul_halaman); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a class="logo" href="index.html">🏛️ <b>MUSEUM NASIONAL<br><small>INDONESIA</small></b></a>
        <form action="katalog.php" method="GET">
            <input type="text" name="q" value="<?php echo htmlspecialchars($keyword_header); ?>" placeholder="Cari nama objek, nomor inventaris, atau kategori...">
            <button type="submit">🔍</button>
        </form>
    </header>

    <nav>
        <a href="index.html">Beranda</a>
        <a class="<?php echo ($halaman_aktif === 'katalog.php') ? 'active' : ''; ?>" href="katalog.php">Katalog</a>
        <a class="<?php echo ($halaman_aktif === 'tambah_koleksi.php') ? 'active' : ''; ?>" href="tambah_koleksi.php">Tambah Koleksi</a>
        <a href="formulir.html">Formulir Pengunjung</a>
        <a href="validasi.php">Validasi Anggota</a>
        <?php if ($user_login !== ''): ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a class="<?php echo ($halaman_aktif === 'login.php') ? 'active' : ''; ?>" href="login.php">Login</a>
        <?php endif; ?>
        <a href="index.html#layanan">Layanan</a>
        <a href="index.html#tentang">Tentang Kami</a>
    </nav>