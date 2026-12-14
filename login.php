<?php
session_start();

$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $raw_user = trim($_POST['username'] ?? '');
    $raw_pass = trim($_POST['password'] ?? '');

    // Sanitasi input untuk mencegah SQL Injection (TP-04)
    $username = preg_replace('/[^a-zA-Z0-9_@.-]/', '', $raw_user);
    $password = $raw_pass;

    if ($username === "admin" && $password === "rahasia") {
        $_SESSION['login_user'] = $username;
        header("Location: katalog.php");
        exit();
    } else {
        $pesan_error = "Akun tidak cocok";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Museum Nasional Indonesia</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: #eef1f3; color: #29343e; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .login-card { width: 100%; max-width: 400px; background: #fff; border: 1px solid #ccd3d8; border-radius: 6px; padding: 28px; }
        .brand { font-size: 12px; font-weight: bold; color: #52616f; margin-bottom: 6px; }
        h1 { font-size: 20px; margin-bottom: 8px; color: #29343e; }
        .desc { font-size: 12px; color: #5d6872; margin-bottom: 20px; line-height: 1.5; }
        label { display: block; font-size: 12px; font-weight: bold; margin-bottom: 6px; }
        input { display: block; width: 100%; padding: 10px 12px; margin-bottom: 14px; border: 1px solid #adb6be; border-radius: 4px; font-size: 13px; }
        button { width: 100%; padding: 11px; background: #52616f; color: #fff; border: 0; border-radius: 4px; font-size: 13px; font-weight: bold; cursor: pointer; }
        button:hover { background: #35414c; }
        .error { background: #ffebe9; border: 1px solid #ff8182; color: #cf222e; padding: 10px 12px; border-radius: 4px; font-size: 12px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="brand">🏛️ MUSEUM NASIONAL INDONESIA</div>
        <h1>Masuk</h1>
        <p class="desc">Silakan login untuk mengelola dan melihat katalog koleksi Museum Nasional Indonesia.</p>

        <?php if (!empty($pesan_error)) : ?>
            <div class="error"><?= htmlspecialchars($pesan_error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>