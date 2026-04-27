<?php
// includes/header.php
if (!isset($pageTitle)) $pageTitle = 'Dashboard';
$user = getCurrentUser();
$notifCount = getUnreadCount($user['id']);
$notifs = getUnreadNotifications($user['id']);
$initials = implode('', array_map(fn($w) => strtoupper($w[0]), array_slice(explode(' ', $user['name']), 0, 2)));
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= sanitize($pageTitle) ?> — <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <?php if (isset($extraHead)) echo $extraHead; ?>
</head>
<body>
<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">🎓</div>
    <div class="logo-name">Claz<span>zy</span></div>
  </div>

  <div class="sidebar-user">
    <div class="avatar"><?= $initials ?></div>
    <div class="user-info">
      <div class="user-name"><?= sanitize($user['name']) ?></div>
      <div class="user-role"><?= ucfirst($user['role'] === 'dosen' ? 'Dosen' : ($user['role'] === 'mahasiswa' ? 'Mahasiswa' : 'Admin')) ?></div>
    </div>
  </div>

  <nav class="sidebar-nav">
    <?php if ($user['role'] === 'mahasiswa'): ?>
      <span class="nav-section-title">Menu Utama</span>
      <a href="<?= BASE_URL ?>/student/" class="nav-item <?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-home"></i></span> Beranda
      </a>
      <a href="<?= BASE_URL ?>/student/profile.php" class="nav-item <?= ($activePage ?? '') === 'profile' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-user"></i></span> Profil
      </a>

      <span class="nav-section-title">Akademik</span>
      <a href="<?= BASE_URL ?>/student/assignments.php" class="nav-item <?= ($activePage ?? '') === 'assignments' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-tasks"></i></span> Tugas
      </a>
      <a href="<?= BASE_URL ?>/student/materials.php" class="nav-item <?= ($activePage ?? '') === 'materials' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-book-open"></i></span> Materi
      </a>
      <a href="<?= BASE_URL ?>/student/progress.php" class="nav-item <?= ($activePage ?? '') === 'progress' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-chart-pie"></i></span> Progress
      </a>

      <span class="nav-section-title">Interaksi</span>
      <a href="<?= BASE_URL ?>/student/forum.php" class="nav-item <?= ($activePage ?? '') === 'forum' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-comments"></i></span> Diskusi
        <?php if ($notifCount > 0): ?><span class="badge"><?= $notifCount ?></span><?php endif; ?>
      </a>

    <?php elseif ($user['role'] === 'dosen'): ?>
      <span class="nav-section-title">Menu Utama</span>
      <a href="<?= BASE_URL ?>/lecturer/" class="nav-item <?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-home"></i></span> Beranda
      </a>
      <a href="<?= BASE_URL ?>/lecturer/profile.php" class="nav-item <?= ($activePage ?? '') === 'profile' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-user"></i></span> Profil
      </a>

      <span class="nav-section-title">Pengajaran</span>
      <a href="<?= BASE_URL ?>/lecturer/assignments.php" class="nav-item <?= ($activePage ?? '') === 'assignments' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-tasks"></i></span> Tugas
      </a>
      <a href="<?= BASE_URL ?>/lecturer/materials.php" class="nav-item <?= ($activePage ?? '') === 'materials' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-book-open"></i></span> Materi
      </a>

      <span class="nav-section-title">Interaksi</span>
      <a href="<?= BASE_URL ?>/lecturer/forum.php" class="nav-item <?= ($activePage ?? '') === 'forum' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-comments"></i></span> Diskusi
      </a>

      <a href="<?= BASE_URL ?>/lecturer/students.php" class="nav-item <?= ($activePage ?? '') === 'students' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-users"></i></span> Mahasiswa
      </a>

    <?php elseif ($user['role'] === 'admin'): ?>
      <span class="nav-section-title">Menu Utama</span>
      <a href="<?= BASE_URL ?>/admin/" class="nav-item <?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span> Dashboard
      </a>

      <span class="nav-section-title">Manajemen</span>
      <a href="<?= BASE_URL ?>/admin/students.php" class="nav-item <?= ($activePage ?? '') === 'students' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-user-graduate"></i></span> Mahasiswa
      </a>
      <a href="<?= BASE_URL ?>/admin/lecturers.php" class="nav-item <?= ($activePage ?? '') === 'lecturers' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-chalkboard-teacher"></i></span> Dosen
      </a>
      <a href="<?= BASE_URL ?>/admin/courses.php" class="nav-item <?= ($activePage ?? '') === 'courses' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-book"></i></span> Mata Kuliah
      </a>

      <span class="nav-section-title">Laporan</span>
      <a href="<?= BASE_URL ?>/admin/reports.php" class="nav-item <?= ($activePage ?? '') === 'reports' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-chart-bar"></i></span> Laporan
      </a>
      <a href="<?= BASE_URL ?>/admin/announcements.php" class="nav-item <?= ($activePage ?? '') === 'announcements' ? 'active' : '' ?>">
        <span class="nav-icon"><i class="fas fa-bullhorn"></i></span> Pengumuman
      </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <a href="<?= BASE_URL ?>/logout.php" class="nav-item" style="color:rgba(239,68,68,0.7);">
      <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span> Keluar
    </a>
</div>
</aside>

<!-- MAIN CONTENT -->
<div class="main-content">

<!-- TOPBAR -->
<header class="topbar">
  <button class="hamburger" onclick="document.getElementById('sidebar').classList.toggle('open')">
    <i class="fas fa-bars"></i>
  </button>
  <div class="topbar-title"><?= sanitize($pageTitle) ?></div>
  <div class="topbar-actions">
    <!-- Search -->
    <div style="position:relative;">
      <div class="search-input-wrap" style="min-width:200px;">
        <span class="search-icon"><i class="fas fa-search"></i></span>
        <input type="text" placeholder="Cari..." id="globalSearch">
      </div>
    </div>
    <!-- Notifications -->
    <div style="position:relative;">
      <button class="notif-btn" title="Notifikasi">
        <i class="fas fa-bell"></i>
        <?php if ($notifCount > 0): ?>
          <span class="notif-badge"><?= $notifCount ?></span>
        <?php endif; ?>
      </button>
      <div class="notif-dropdown">
        <div class="notif-dropdown-header">
          <span class="fw-700" style="font-size:14px;">Notifikasi</span>
          <span class="text-muted text-xs"><?= $notifCount ?> belum dibaca</span>
        </div>
        <?php if (empty($notifs)): ?>
          <div style="padding:24px;text-align:center;color:var(--gray-400);font-size:13px;">
            <i class="fas fa-bell-slash" style="font-size:24px;margin-bottom:8px;display:block;"></i>
            Tidak ada notifikasi baru
          </div>
        <?php else: ?>
          <?php foreach ($notifs as $n): ?>
            <div class="notif-item unread">
              <div class="notif-dot"></div>
              <div>
                <div class="fw-600" style="font-size:13px;"><?= sanitize($n['title']) ?></div>
                <div class="text-muted text-xs" style="margin-top:3px;"><?= sanitize($n['message']) ?></div>
                <div class="text-xs text-primary" style="margin-top:4px;"><?= timeAgo($n['created_at']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <!-- User -->
    <div class="topbar-user">
      <div class="avatar"><?= $initials ?></div>
      <div class="user-name"><?= sanitize(explode(' ', $user['name'])[0]) ?></div>
    </div>
  </div>
</header>

<div class="page-content">