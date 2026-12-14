<?php
session_start();

if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

require_once "service/database.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: katalog.php");
    exit();
}

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_post            = intval(isset($_POST['id_koleksi']) ? $_POST['id_koleksi'] : $id);
    $nama_benda         = mysqli_real_escape_string($db, trim(isset($_POST['nama_objek']) ? $_POST['nama_objek'] : ''));
    $kondisi_konservasi = mysqli_real_escape_string($db, trim(isset($_POST['kondisi_konservasi']) ? $_POST['kondisi_konservasi'] : 'Baik'));
    $vitrin_ruang_pamer = mysqli_real_escape_string($db, trim(isset($_POST['vitrin_ruang_pamer']) ? $_POST['vitrin_ruang_pamer'] : ''));
    $keterangan_sejarah = mysqli_real_escape_string($db, trim(isset($_POST['keterangan_sejarah']) ? $_POST['keterangan_sejarah'] : ''));

    if ($nama_benda !== "") {
        $sql_update = "UPDATE koleksi_museum SET
                           nama_objek = '$nama_benda',
                           kondisi_konservasi = '$kondisi_konservasi',
                           vitrin_ruang_pamer = '$vitrin_ruang_pamer',
                           keterangan_sejarah = '$keterangan_sejarah'
                       WHERE id_koleksi = $id_post";

        if (mysqli_query($db, $sql_update)) {
            header("Location: katalog.php?status=updated");
            exit();
        } else {
            $pesan_error = "Gagal memperbarui data: " . mysqli_error($db);
        }
    } else {
        $pesan_error = "Nama benda tidak boleh kosong.";
    }
}

$res = mysqli_query($db, "SELECT * FROM koleksi_museum WHERE id_koleksi = $id LIMIT 1");
$data = ($res) ? mysqli_fetch_assoc($res) : null;

if (!$data) {
    header("Location: katalog.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Kondisi & Vitrin Artefak | Museum Nasional</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a class="logo" href="index.html">🏛️ <b>MUSEUM NASIONAL<br><small>INDONESIA</small></b></a>
        <form action="katalog.php" method="GET">
            <input type="text" name="q" placeholder="Cari nama artefak, era sejarah, asal temuan, kategori...">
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
                <h2>Update Kondisi Artefak, Keterangan Sejarah & Vitrin</h2>
                <small>No. Registrasi: <b><?php echo htmlspecialchars($data['nomor_inventaris']); ?></b></small>
            </div>
            <a href="katalog.php">← Kembali ke Katalog</a>
        </div>

        <?php if ($pesan_error !== ""): ?>
            <div style="background:#ffebe9; border:1px solid #ff8182; color:#cf222e; padding:12px; border-radius:4px; font-size:12px; margin-bottom:15px;">
                ❌ <?php echo htmlspecialchars($pesan_error); ?>
            </div>
        <?php endif; ?>

        <form action="edit_koleksi.php?id=<?php echo $id; ?>" method="POST" style="display:block; width:100%; height:auto; border:1px solid #d0d6db; padding:20px; border-radius:5px; background:#f9fafb;">
            <input type="hidden" name="id_koleksi" value="<?php echo intval($data['id_koleksi']); ?>">

            <div style="margin-bottom:14px;">
                <label for="nama_objek" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Nama Benda</label>
                <input type="text" id="nama_objek" name="nama_objek" value="<?php echo htmlspecialchars($data['nama_objek']); ?>" required style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="kondisi_konservasi" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Kondisi Konservasi</label>
                <?php $kondisi_saat_ini = !empty($data['kondisi_konservasi']) ? $data['kondisi_konservasi'] : 'Baik'; ?>
                <select id="kondisi_konservasi" name="kondisi_konservasi" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px; background:#fff;">
                    <option value="Baik" <?php echo ($kondisi_saat_ini === 'Baik') ? 'selected' : ''; ?>>Baik</option>
                    <option value="Perlu Konservasi Ringan" <?php echo ($kondisi_saat_ini === 'Perlu Konservasi Ringan') ? 'selected' : ''; ?>>Perlu Konservasi Ringan</option>
                    <option value="Perlu Konservasi Intensif" <?php echo ($kondisi_saat_ini === 'Perlu Konservasi Intensif') ? 'selected' : ''; ?>>Perlu Konservasi Intensif</option>
                    <option value="Dalam Perawatan" <?php echo ($kondisi_saat_ini === 'Dalam Perawatan') ? 'selected' : ''; ?>>Dalam Perawatan</option>
                </select>
            </div>

            <div style="margin-bottom:14px;">
                <label for="vitrin_ruang_pamer" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Vitrin / Ruang Pamer</label>
                <input type="text" id="vitrin_ruang_pamer" name="vitrin_ruang_pamer" value="<?php echo htmlspecialchars(isset($data['vitrin_ruang_pamer']) ? $data['vitrin_ruang_pamer'] : ''); ?>" placeholder="Contoh: Vitrin B-02, Ruang Tekstil & Batik" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:18px;">
                <label for="keterangan_sejarah" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Keterangan Sejarah</label>
                <textarea id="keterangan_sejarah" name="keterangan_sejarah" rows="4" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;"><?php echo htmlspecialchars(isset($data['keterangan_sejarah']) ? $data['keterangan_sejarah'] : ''); ?></textarea>
            </div>

            <button type="submit" class="btn" style="width:auto; padding:10px 18px; font-size:12px;">Simpan Perubahan</button>
        </form>
    </main>

    <footer>© 2026 Museum Nasional Indonesia | ☎ (021) 12345678 | 📍 Jakarta</footer>
</body>
</html>