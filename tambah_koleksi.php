<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

require_once "service/database.php";

$pesan_sukses = "";
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $no_registrasi      = mysqli_real_escape_string($db, trim(isset($_POST['nomor_inventaris']) ? $_POST['nomor_inventaris'] : ''));
        $nama_benda         = mysqli_real_escape_string($db, trim(isset($_POST['nama_objek']) ? $_POST['nama_objek'] : ''));
        $kategori_koleksi   = mysqli_real_escape_string($db, trim(isset($_POST['kategori_koleksi']) ? $_POST['kategori_koleksi'] : ''));
        $era_sejarah        = mysqli_real_escape_string($db, trim(isset($_POST['era_sejarah']) ? $_POST['era_sejarah'] : ''));
        $asal_temuan        = mysqli_real_escape_string($db, trim(isset($_POST['asal_temuan']) ? $_POST['asal_temuan'] : ''));
        $bahan_dimensi      = mysqli_real_escape_string($db, trim(isset($_POST['bahan_dimensi']) ? $_POST['bahan_dimensi'] : ''));
        $kondisi_konservasi = mysqli_real_escape_string($db, trim(isset($_POST['kondisi_konservasi']) ? $_POST['kondisi_konservasi'] : 'Baik'));
        $vitrin_ruang_pamer = mysqli_real_escape_string($db, trim(isset($_POST['vitrin_ruang_pamer']) ? $_POST['vitrin_ruang_pamer'] : ''));
        $keterangan_sejarah = mysqli_real_escape_string($db, trim(isset($_POST['keterangan_sejarah']) ? $_POST['keterangan_sejarah'] : ''));
        $tahun_perolehan    = intval((isset($_POST['tahun_perolehan']) && $_POST['tahun_perolehan'] !== '') ? $_POST['tahun_perolehan'] : date('Y'));

        if ($no_registrasi !== "" && $nama_benda !== "" && $kategori_koleksi !== "") {
            $sql = "INSERT INTO koleksi_museum (
                        nomor_inventaris,
                        nama_objek,
                        kategori_koleksi,
                        era_sejarah,
                        asal_temuan,
                        bahan_dimensi,
                        kondisi_konservasi,
                        vitrin_ruang_pamer,
                        keterangan_sejarah,
                        tahun_perolehan
                    ) VALUES (
                        '$no_registrasi',
                        '$nama_benda',
                        '$kategori_koleksi',
                        '$era_sejarah',
                        '$asal_temuan',
                        '$bahan_dimensi',
                        '$kondisi_konservasi',
                        '$vitrin_ruang_pamer',
                        '$keterangan_sejarah',
                        $tahun_perolehan
                    )";

            if (mysqli_query($db, $sql)) {
                $pesan_sukses = "Artefak '$nama_benda' ($no_registrasi) berhasil disimpan ke tabel koleksi_museum.";
            } else {
                $pesan_error = "Gagal menyimpan data: " . mysqli_error($db);
            }
        } else {
            $pesan_error = "Harap isi No. Registrasi, Nama Benda, dan Kategori Koleksi.";
        }
    } catch (Throwable $e) {
        $pesan_error = "Kesalahan sistem: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Artefak | Museum Nasional</title>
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
        <a href="katalog.php">Katalog</a>
        <a class="active" href="tambah_koleksi.php">Tambah Koleksi</a>
        <a href="formulir.html">Formulir Pengunjung</a>
        <a href="validasi.php">Validasi Anggota</a>
        <a href="logout.php">Logout</a>
        <a href="index.html#layanan">Layanan</a>
        <a href="index.html#tentang">Tentang Kami</a>
    </nav>

    <main>
        <div class="title">
            <div>
                <h2>Registrasi Artefak / Koleksi Museum Baru</h2>
                <small>Kurator / Konservator: <b><?php echo htmlspecialchars($_SESSION['login_user']); ?></b> — Tabel <b>koleksi_museum</b></small>
            </div>
            <a href="katalog.php">← Kembali ke Katalog</a>
        </div>

        <?php if ($pesan_sukses !== ""): ?>
            <div style="background:#f0fff4; border:1px solid #2ea043; color:#116329; padding:12px; border-radius:4px; font-size:12px; margin-bottom:15px;">
                ✅ <?php echo htmlspecialchars($pesan_sukses); ?> — <a href="katalog.php" style="text-decoration:underline; font-weight:bold;">Lihat di Katalog</a>
            </div>
        <?php endif; ?>

        <?php if ($pesan_error !== ""): ?>
            <div style="background:#ffebe9; border:1px solid #ff8182; color:#cf222e; padding:12px; border-radius:4px; font-size:12px; margin-bottom:15px;">
                ❌ <?php echo htmlspecialchars($pesan_error); ?>
            </div>
        <?php endif; ?>

        <form action="tambah_koleksi.php" method="POST" style="display:block; width:100%; height:auto; border:1px solid #d0d6db; padding:20px; border-radius:5px; background:#f9fafb;">
            <div style="margin-bottom:14px;">
                <label for="nomor_inventaris" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">No. Registrasi *</label>
                <input type="text" id="nomor_inventaris" name="nomor_inventaris" placeholder="Contoh: REG-MNI-2026-021" required style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="nama_objek" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Nama Benda *</label>
                <input type="text" id="nama_objek" name="nama_objek" placeholder="Contoh: Kain Batik Parang Rusak Klasik" required style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="kategori_koleksi" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Kategori Koleksi *</label>
                <select id="kategori_koleksi" name="kategori_koleksi" required style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px; background:#fff;">
                    <option value="">-- Pilih Kategori Koleksi --</option>
                    <option value="Arca">Arca</option>
                    <option value="Prasasti">Prasasti</option>
                    <option value="Kain Batik">Kain Batik</option>
                    <option value="Dokumen">Dokumen</option>
                    <option value="Keramik">Keramik</option>
                    <option value="Tekstil">Tekstil</option>
                    <option value="Lukisan">Lukisan</option>
                </select>
            </div>

            <div style="margin-bottom:14px;">
                <label for="era_sejarah" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Era / Zaman Sejarah</label>
                <input type="text" id="era_sejarah" name="era_sejarah" placeholder="Contoh: Masa Mataram Islam (Abad ke-18)" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="asal_temuan" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Asal Temuan</label>
                <input type="text" id="asal_temuan" name="asal_temuan" placeholder="Contoh: Yogyakarta / Surakarta, Jawa Tengah" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="bahan_dimensi" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Bahan / Dimensi</label>
                <input type="text" id="bahan_dimensi" name="bahan_dimensi" placeholder="Contoh: Kain katun mori tulis pewarna alam, 245 x 108 cm" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="kondisi_konservasi" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Kondisi Konservasi</label>
                <select id="kondisi_konservasi" name="kondisi_konservasi" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px; background:#fff;">
                    <option value="Baik">Baik</option>
                    <option value="Perlu Konservasi Ringan">Perlu Konservasi Ringan</option>
                    <option value="Perlu Konservasi Intensif">Perlu Konservasi Intensif</option>
                    <option value="Dalam Perawatan">Dalam Perawatan</option>
                </select>
            </div>

            <div style="margin-bottom:14px;">
                <label for="vitrin_ruang_pamer" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Vitrin / Ruang Pamer</label>
                <input type="text" id="vitrin_ruang_pamer" name="vitrin_ruang_pamer" placeholder="Contoh: Vitrin C-01, Ruang Tekstil & Wastra Nusantara" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:14px;">
                <label for="tahun_perolehan" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Tahun Perolehan</label>
                <input type="number" id="tahun_perolehan" name="tahun_perolehan" placeholder="Contoh: 2026" min="1" max="2026" style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;">
            </div>

            <div style="margin-bottom:18px;">
                <label for="keterangan_sejarah" style="display:block; font-size:12px; font-weight:bold; margin-bottom:6px;">Keterangan Sejarah</label>
                <textarea id="keterangan_sejarah" name="keterangan_sejarah" rows="3" placeholder="Catatan konteks sejarah, gaya seni, atau hasil konservasi..." style="width:100%; border:1px solid #adb6be; border-radius:4px; padding:10px; font-size:13px;"></textarea>
            </div>

            <button type="submit" class="btn" style="width:auto; padding:10px 18px; font-size:12px;">Simpan Artefak ke Database</button>
        </form>
    </main>

    <footer>© 2026 Museum Nasional Indonesia | ☎ (021) 12345678 | 📍 Jakarta</footer>
</body>
</html>