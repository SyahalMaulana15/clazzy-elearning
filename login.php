<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === 'admin') header('Location: ' . BASE_URL . '/admin/');
    elseif ($role === 'dosen') header('Location: ' . BASE_URL . '/lecturer/');
    else header('Location: ' . BASE_URL . '/student/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$identifier || !$password) {
        $error = 'Harap isi semua kolom.';
    } else {
        $user = login($identifier, $password, false);
        if ($user) {
            if ($user['role'] === 'mahasiswa') header('Location: ' . BASE_URL . '/student/');
            elseif ($user['role'] === 'dosen') header('Location: ' . BASE_URL . '/lecturer/');
            else header('Location: ' . BASE_URL . '/admin/');
            exit;
        } else {
            $error = 'Email/NIM/NIP atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Clazzy E-Learning</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="auth-wrapper">
  <!-- Decorative elements -->
  <div class="particle" style="width:120px;height:120px;background:rgba(108,60,225,0.15);top:10%;left:5%;animation-delay:0s;"></div>
  <div class="particle" style="width:80px;height:80px;background:rgba(6,182,212,0.15);top:60%;left:3%;animation-delay:2s;"></div>
  <div class="particle" style="width:60px;height:60px;background:rgba(245,158,11,0.15);top:80%;right:10%;animation-delay:1s;"></div>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="logo-text">
          <div class="logo-icon">🎓</div>
          Clazzy
        </div>
        <p>E-Learning Management System</p>
      </div>

      <h2 class="auth-title">Selamat Datang!</h2>
      <p class="auth-subtitle">Masuk ke akun mahasiswa atau dosen Anda</p>

      <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= sanitize($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label>Email / NIM / NIP</label>
          <div class="input-icon-wrap">
            <span class="icon"><i class="fas fa-user"></i></span>
            <input type="text" name="identifier" class="form-control"
              placeholder="Masukkan email, NIM, atau NIP"
              value="<?= sanitize($_POST['identifier'] ?? '') ?>" required autofocus>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-icon-wrap">
            <span class="icon"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control"
              placeholder="Masukkan password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
          <i class="fas fa-sign-in-alt"></i> Masuk
        </button>
      </form>

      <div class="auth-switch" style="margin-top:20px;">
        <a href="<?= BASE_URL ?>/admin/login.php">
          <i class="fas fa-shield-alt"></i> Login sebagai Admin
        </a>
      </div>
    </div>

    <div class="auth-footer">
      <p>Demo: <strong>rizky.pratama@mhs.clazzy.id</strong> / password</p>
      <p style="margin-top:4px;">Dosen: <strong>ahmad.fauzi@clazzy.id</strong> / password</p>
    </div>
  </div>
</div>
</body>
</html>