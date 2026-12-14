<?php
session_start();

if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

require_once "service/database.php";

$keyword = "";
if (isset($_GET['q']) && trim($_GET['q']) !== "") {
    $keyword = mysqli_real_escape_string($db, trim($_GET['q']));
    $query = "SELECT * FROM koleksi_museum
              WHERE nama_objek LIKE '%$keyword%'
                 OR era_sejarah LIKE '%$keyword%'
                 OR asal_temuan LIKE '%$keyword%'
                 OR kategori_koleksi LIKE '%$keyword%'
                 OR nomor_inventaris LIKE '%$keyword%'
              ORDER BY id_koleksi DESC";
} else {
    $query = "SELECT * FROM koleksi_museum ORDER BY id_koleksi DESC";
}

$result = mysqli_query($db, $query);
$jumlah_data = ($result) ? mysqli_num_rows($result) : 0;

$status_pesan = isset($_GET['status']) ? $_GET['status'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog & Inventaris Artefak | Museum Nasional</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a class="logo" href="index.html">🏛️ <b>MUSEUM NASIONAL<br><small>INDONESIA</small></b></a>
        <form action="katalog.php" method="GET">
            <input type="text" name="q" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Cari nama artefak, era sejarah, asal temuan, kategori...">
            <button type="submit">🔍</button>
        </form>
    </header>

    <nav>
        <a href="index.html">Beranda</a>
        <a class="active" href="katalog.php">Katalog</a>
        <a href="tambah_koleksi.php">Tambah Koleksi</a>
        <a href="formulir.html">Formulir Pengunjung</a>
        <a href="validasi.php">Validasi Anggota</a>
        <a href="logout.php">Logout</a>
        <a href="index.html#layanan">Layanan</a>
        <a href="index.html#tentang">Tentang Kami</a>
    </nav>

    <main>
        <div class="title">
            <div>
                <h2>Inventaris & Katalog Artefak Museum</h2>
                <small>Kurator / Konservator: <b><?php echo htmlspecialchars($_SESSION['login_user']); ?></b> — Menampilkan <?php echo $jumlah_data; ?> data dari <b>koleksi_museum</b></small>
            </div>
            <a class="btn" href="tambah_koleksi.php">+ Registrasi Artefak</a>
        </div>

        <?php if ($status_pesan === 'updated'): ?>
            <div style="background:#f0fff4; border:1px solid #2ea043; color:#116329; padding:12px; border-radius:4px; font-size:12px; margin-bottom:15px;">
                ✅ Data artefak berhasil diperbarui.
            </div>
        <?php elseif ($status_pesan === 'deleted'): ?>
            <div style="background:#f0fff4; border:1px solid #2ea043; color:#116329; padding:12px; border-radius:4px; font-size:12px; margin-bottom:15px;">
                ✅ Data artefak berhasil dihapus dari inventaris database.
            </div>
        <?php endif; ?>

        <?php if ($keyword !== ""): ?>
            <div class="search-info">
                Hasil pencarian untuk: <b>"<?php echo htmlspecialchars($keyword); ?>"</b> — <a href="katalog.php" style="text-decoration:underline;">Reset Pencarian</a>
            </div>
        <?php endif; ?>

        <?php if (!$result): ?>
            <div style="background:#ffebe9; border:1px solid #ff8182; color:#cf222e; padding:12px; border-radius:4px; font-size:12px; margin-bottom:15px;">
                ❌ Kueri gagal dijalankan: <?php echo htmlspecialchars(mysqli_error($db)); ?>
            </div>
        <?php endif; ?>

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:12px; margin-top:10px;">
                <thead>
                    <tr style="background:#4f5964; color:#fff; text-align:left;">
                        <th style="padding:10px; border:1px solid #ccd3d8;">No</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">No. Registrasi</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Nama Benda</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Kategori</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Era / Zaman Sejarah</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Asal Temuan</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Bahan / Dimensi</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Kondisi Konservasi</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Vitrin / Ruang Pamer</th>
                        <th style="padding:10px; border:1px solid #ccd3d8;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($jumlah_data > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php
                            $id_item   = intval($row['id_koleksi']);
                            $era       = !empty($row['era_sejarah']) ? $row['era_sejarah'] : '-';
                            $asal      = !empty($row['asal_temuan']) ? $row['asal_temuan'] : '-';
                            $bahan     = !empty($row['bahan_dimensi']) ? $row['bahan_dimensi'] : '-';
                            $kondisi   = !empty($row['kondisi_konservasi']) ? $row['kondisi_konservasi'] : 'Baik';
                            $vitrin    = !empty($row['vitrin_ruang_pamer']) ? $row['vitrin_ruang_pamer'] : '-';
                            ?>
                            <tr>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo $no++; ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><b><?php echo htmlspecialchars($row['nomor_inventaris']); ?></b></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;">
                                    <b><?php echo htmlspecialchars($row['nama_objek']); ?></b>
                                    <?php if (!empty($row['keterangan_sejarah'])): ?>
                                        <br><small style="color:#57606a;"><?php echo htmlspecialchars($row['keterangan_sejarah']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo htmlspecialchars($row['kategori_koleksi']); ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo htmlspecialchars($era); ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo htmlspecialchars($asal); ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo htmlspecialchars($bahan); ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo htmlspecialchars($kondisi); ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8;"><?php echo htmlspecialchars($vitrin); ?></td>
                                <td style="padding:9px 10px; border:1px solid #ccd3d8; white-space:nowrap;">
                                    <a href="edit_koleksi.php?id=<?php echo $id_item; ?>">Edit</a> |
                                    <a href="hapus_koleksi.php?id=<?php echo $id_item; ?>" onclick="return confirm('Yakin ingin menghapus artefak ini dari inventaris database?');" style="color:#cf222e;">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="padding:20px; text-align:center; border:1px solid #ccd3d8; color:#66717b;">
                                Belum ada data artefak yang sesuai dengan kriteria atau database.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>© 2026 Museum Nasional Indonesia | ☎ (021) 12345678 | 📍 Jakarta</footer>
</body>
</html>