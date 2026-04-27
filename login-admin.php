<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn() && $_SESSION['role'] === 'admin') {
    header('Location: ' . BASE_URL . '/admin/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$email || !$password) {
        $error = 'Harap isi semua kolom.';
    } else {
        $user = login($email, $password, true);
        if ($user) {
            header('Location: ' . BASE_URL . '/admin/');
            exit;
        } else {
            $error = 'Email atau password admin salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — Clazzy E-Learning</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    .auth-wrapper { background: linear-gradient(135deg, #0A0A1A 0%, #0F1630 50%, #1A0A2E 100%); }
    .admin-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(245,158,11,0.2); color: #FCD34D;
      padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700;
      letter-spacing: 1px; text-transform: uppercase; margin-bottom: 20px;
      border: 1px solid rgba(245,158,11,0.3);
    }
  </style>
</head>
<body>
<div class="auth-wrapper">
  <div class="particle" style="width:200px;height:200px;background:rgba(245,158,11,0.08);top:-50px;right:-50px;animation-delay:0s;"></div>
  <div class="particle" style="width:100px;height:100px;background:rgba(108,60,225,0.15);bottom:10%;left:5%;animation-delay:1.5s;"></div>

  <div class="auth-container">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="logo-text">
          <div class="logo-icon">🎓</div>
          Clazzy
        </div>
        <p>E-Learning Management System</p>
      </div>

      <div style="text-align:center;">
        <div class="admin-badge"><i class="fas fa-shield-alt"></i> Admin Panel</div>
      </div>

      <h2 class="auth-title">Login Administrator</h2>
      <p class="auth-subtitle">Akses khusus untuk pengelola sistem</p>

      <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= sanitize($error) ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group">
          <label>Email Admin</label>
          <div class="input-icon-wrap">
            <span class="icon"><i class="fas fa-envelope"></i></span>
            <input type="email" name="email" class="form-control"
              placeholder="admin@clazzy.id"
              value="<?= sanitize($_POST['email'] ?? '') ?>" required autofocus>
          </div>
        </div>
        <div class="form-group">
          <label>Password</label>
          <div class="input-icon-wrap">
            <span class="icon"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control"
              placeholder="Password admin" required>
          </div>
        </div>
        <button type="submit" class="btn btn-block" style="background:linear-gradient(135deg,#D97706,#F59E0B);color:white;margin-top:8px;padding:13px;font-weight:700;border:none;border-radius:8px;cursor:pointer;">
          <i class="fas fa-shield-alt"></i> Masuk sebagai Admin
        </button>
      </form>

      <div class="auth-switch" style="margin-top:20px;">
        <a href="<?= BASE_URL ?>/login.php">
          <i class="fas fa-arrow-left"></i> Kembali ke Login Pengguna
        </a>
      </div>
    </div>
    <div class="auth-footer">
      <p>Demo: <strong>admin@clazzy.id</strong> / password</p>
    </div>
  </div>
</div>
</body>
</html>