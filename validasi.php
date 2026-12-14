<?php
$nama_anggota = "";
$kategori_anggota = "";
$tahun_daftar = 2026;
$status_validasi = "";
$sudah_submit = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sudah_submit = true;
    $nama_anggota = htmlspecialchars(trim($_POST['nama_anggota'] ?? ''));
    $kategori_anggota = htmlspecialchars(trim($_POST['kategori_anggota'] ?? ''));
    $tahun_daftar = intval($_POST['tahun_daftar'] ?? 2026);

    if ($tahun_daftar >= 2025) {
        $status_validasi = "aktif";
    } else {
        $status_validasi = "kedaluwarsa";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Validasi Keanggotaan - Museum Nasional</title>
  <style>
    * { box-sizing: border-box; }
    body { font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 0; color: #333; }
    header { background: #fff; padding: 15px 30px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }
    .logo { text-decoration: none; color: #000; font-weight: bold; }
    nav { background: #e2e8f0; padding: 10px 30px; display: flex; flex-wrap: wrap; gap: 20px; }
    nav a { text-decoration: none; color: #333; font-weight: bold; font-size: 14px; }
    nav a.active { color: #000; border-bottom: 2px solid #52616f; padding-bottom: 2px; }
    .container { max-width: 700px; margin: 40px auto; background: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    h2 { margin-top: 0; color: #1f2328; font-size: 22px; }
    p { font-size: 13px; color: #57606a; line-height: 1.5; }
    .form-group { margin-bottom: 20px; }
    label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 8px; color: #24292f; }
    input, select { display: block; width: 100%; height: 42px; padding: 8px 12px; border: 1px solid #8c959f; border-radius: 4px; font-size: 14px; background: #ffffff; }
    button { display: block; width: 100%; height: 44px; background: #52616f; color: #ffffff; border: none; border-radius: 4px; font-size: 14px; font-weight: bold; cursor: pointer; margin-top: 10px; }
    button:hover { background: #35414c; }
    .result-box { margin-top: 30px; padding: 20px; border-radius: 6px; }
    .result-active { background-color: #f0fff4; border: 1px solid #2ea043; color: #116329; }
    .result-expired { background-color: #ffebe9; border: 1px solid #ff8182; color: #cf222e; }
    footer { text-align: center; padding: 20px; font-size: 12px; color: #666; margin-top: 40px; border-top: 1px solid #ddd; background: #fff; }
  </style>
</head>
<body>
  <header>
    <a class="logo" href="index.html">🏛️ MUSEUM NASIONAL INDONESIA</a>
  </header>

  <nav>
    <a href="index.html">Beranda</a>
    <a href="katalog.html">Katalog</a>
    <a href="formulir.html">Formulir Pengunjung</a>
    <a class="active" href="validasi.php">Validasi Anggota</a>
    <a href="login.php">Login</a>
    <a href="index.html#layanan">Layanan</a>
    <a href="index.html#tentang">Tentang Kami</a>
  </nav>

  <div class="container">
    <h2>Validasi Keanggotaan Riset Museum</h2>
    <p>Sistem pemeriksaan otomatis status keaktifan kartu anggota peneliti, akademisi, atau mitra institusi Museum Nasional.</p>

    <form action="validasi.php" method="POST">
      <div class="form-group">
        <label for="nama_anggota">Nama Lengkap Anggota / Peneliti:</label>
        <input type="text" id="nama_anggota" name="nama_anggota" value="<?php echo htmlspecialchars($nama_anggota); ?>" required placeholder="Masukkan nama lengkap">
      </div>

      <div class="form-group">
        <label for="kategori_anggota">Kategori Keanggotaan:</label>
        <select id="kategori_anggota" name="kategori_anggota" required>
          <option value="">-- Pilih Kategori --</option>
          <option value="Peneliti Akademik" <?php if ($kategori_anggota === 'Peneliti Akademik') echo 'selected'; ?>>Peneliti Akademik</option>
          <option value="Mahasiswa Riset" <?php if ($kategori_anggota === 'Mahasiswa Riset') echo 'selected'; ?>>Mahasiswa Riset</option>
          <option value="Mitra Institusi" <?php if ($kategori_anggota === 'Mitra Institusi') echo 'selected'; ?>>Mitra Institusi Museum</option>
        </select>
      </div>

      <div class="form-group">
        <label for="tahun_daftar">Tahun Pendaftaran / Perpanjangan Kartu:</label>
        <input type="number" id="tahun_daftar" name="tahun_daftar" value="<?php echo $tahun_daftar; ?>" min="2020" max="2026" required placeholder="Contoh: 2026">
      </div>

      <button type="submit">Periksa Status Anggota</button>
    </form>

    <?php if ($sudah_submit): ?>
      <div class="result-box <?php echo ($status_validasi === 'aktif') ? 'result-active' : 'result-expired'; ?>">
        <h3 style="margin-top: 0; font-size: 15px;">Hasil Validasi Sistem PHP:</h3>
        <p style="margin: 4px 0;"><b>Nama Anggota:</b> <?php echo $nama_anggota; ?></p>
        <p style="margin: 4px 0;"><b>Kategori:</b> <?php echo $kategori_anggota; ?></p>
        <p style="margin: 4px 0 12px 0;"><b>Tahun Terdaftar:</b> <?php echo $tahun_daftar; ?></p>
        <hr style="border: 0; border-top: 1px solid rgba(0,0,0,0.1); margin: 10px 0;">

        <?php if ($status_validasi === 'aktif'): ?>
          <p style="margin: 4px 0;">✅ <b>Status Keanggotaan:</b> <b>AKTIF</b></p>
          <p style="margin: 4px 0;">Akses fasilitas riset dan arsip digital museum diizinkan.</p>
        <?php else: ?>
          <p style="margin: 4px 0;">❌ <b>Status Keanggotaan:</b> <b>KEDALUWARSA (EXPIRED)</b></p>
          <p style="margin: 4px 0;">Masa berlaku kartu telah habis. Silakan lakukan perpanjangan.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <footer>
    © 2026 Museum Nasional Indonesia | Proyek Sistem Informasi GLAM
  </footer>
</body>
</html>