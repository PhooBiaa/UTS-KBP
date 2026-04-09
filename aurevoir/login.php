<?php
require 'functions.php';

if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

$error = false;
$login_success = false;
$reg_success = false;
$username_exists = false;

if (isset($_POST["login"])) {
    if (login($_POST)) {
        $login_success = true;
    } else {
        $error = true;
    }
}

if (isset($_POST["register"])) {
    $hasil = register($_POST);
    if ($hasil === "terdaftar") {
        $username_exists = true;
    } elseif ($hasil > 0) {
        $reg_success = true;
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AuRevoir — Masuk atau Daftar</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: flex; align-items: center; justify-content: center; background: #0d0f14; min-height: 100vh; margin: 0; font-family: 'Inter', sans-serif; }
        .login-box { background: #181c26; padding: 40px; border-radius: 24px; border: 1px solid #232840; width: 100%; max-width: 350px; text-align: center; position: relative; z-index: 10; }
        .login-header h1 { font-size: 2rem; color: #fff; margin-bottom: 5px; font-weight: 800; }
        .login-header h1 span { color: #4f8ef7; }
        .login-header p { color: #6b7497; font-size: 0.85rem; margin-bottom: 30px; }
        .login-input { width: 100%; padding: 14px; background: #13161e; border: 1px solid #232840; border-radius: 12px; color: #fff; margin-bottom: 15px; outline: none; box-sizing: border-box; font-size: 0.9rem; }
        .login-input:focus { border-color: #4f8ef7; }
        .btn-primary { width: 100%; padding: 14px; background: #4f8ef7; border: none; border-radius: 12px; color: #fff; font-weight: 700; cursor: pointer; transition: 0.3s; font-size: 1rem; }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-2px); }
        .footer-link { margin-top: 25px; color: #6b7497; font-size: 0.85rem; }
        .footer-link a { color: #4f8ef7; text-decoration: none; font-weight: 700; cursor: pointer; }
        .err { background: rgba(242,92,122,0.1); color: #f25c7a; padding: 12px; border-radius: 10px; font-size: 0.8rem; margin-bottom: 20px; border: 1px solid rgba(242,92,122,0.2); }
        .popup-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(13, 15, 20, 0.9); display: flex; align-items: center; justify-content: center; z-index: 9999; }
        .popup-box { background: #181c26; padding: 40px; border-radius: 24px; text-align: center; border: 1px solid #232840; width: 100%; max-width: 320px; animation: popIn 0.3s ease-out; }
        .popup-icon { width: 80px; height: 80px; background: rgba(34, 211, 160, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 45px; margin: 0 auto 20px; }
        .popup-title { font-size: 1.5rem; font-weight: 800; color: #fff; margin-bottom: 25px; line-height: 1.3; }
        .popup-btn { background: #22d3a0; color: #0d0f14; font-weight: 800; border: none; padding: 16px; width: 100%; border-radius: 12px; cursor: pointer; font-size: 1rem; }
        @keyframes popIn { 0% { transform: scale(0.8); opacity: 0; } 100% { transform: scale(1); opacity: 1; } }
        .hidden { display: none; }
    </style>
</head>
<body>

<?php if ($login_success): ?>
    <div class="popup-overlay">
        <div class="popup-box">
            <div class="popup-icon">😁</div>
            <div class="popup-title">Selamat Datang!</div>
            <button class="popup-btn" onclick="window.location.href='index.php'">Lanjutkan</button>
        </div>
    </div>
<?php endif; ?>

<?php if ($reg_success): ?>
    <div class="popup-overlay">
        <div class="popup-box">
            <div class="popup-icon">✅</div>
            <div class="popup-title">Akun Berhasil<br>Dibuat!</div>
            <button class="popup-btn" onclick="window.location.href='login.php'">Login Sekarang</button>
        </div>
    </div>
<?php endif; ?>

<div class="login-box" id="loginForm">
    <div class="login-header">
        <h1>Au<span>Revoir</span></h1>
        <p>Silakan masuk ke akun Anda</p>
    </div>
    <?php if($error && !isset($_POST['register'])): ?><div class="err">Username atau Password salah!</div><?php endif; ?>
    <form action="" method="post" autocomplete="off">
        <input type="text" name="username" class="login-input" placeholder="Username" required autocomplete="off">
        <input type="password" name="password" class="login-input" placeholder="Password" required autocomplete="new-password">
        <button type="submit" name="login" class="btn-primary">Login Sekarang</button>
    </form>
    <div class="footer-link">
        Belum Punya Akun? <a onclick="toggleForm()">Daftar Sekarang</a>
    </div>
</div>

<div class="login-box hidden" id="registerForm">
    <div class="login-header">
        <h1>Daftar<span> Akun</span></h1>
        <p>Buat akun baru sebagai User</p>
    </div>
    <?php if($username_exists): ?><div class="err">Username sudah digunakan!</div><?php endif; ?>
    <form action="" method="post" autocomplete="off">
        <input type="text" name="username" class="login-input" placeholder="Username Baru" required autocomplete="off">
        <input type="password" name="password" class="login-input" placeholder="Password Baru" required autocomplete="new-password">
        <button type="submit" name="register" class="btn-primary" style="background: #22d3a0; color: #0d0f14;">Daftar Sekarang</button>
    </form>
    <div class="footer-link">
        Sudah Punya Akun? <a onclick="toggleForm()">Login Sekarang</a>
    </div>
</div>

<script>
    function toggleForm() {
        document.getElementById('loginForm').classList.toggle('hidden');
        document.getElementById('registerForm').classList.toggle('hidden');
    }
    <?php if($username_exists): ?> toggleForm(); <?php endif; ?>
</script>

</body>
</html>