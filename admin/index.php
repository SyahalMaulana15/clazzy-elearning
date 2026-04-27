<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$db = getDB();

// Ambil statistik cepat
$totalStudent = $db->query("SELECT COUNT(*) FROM users WHERE role='mahasiswa'")->fetch_row()[0];
$totalLecturer = $db->query("SELECT COUNT(*) FROM users WHERE role='dosen'")->fetch_row()[0];
$totalCourse = $db->query("SELECT COUNT(*) FROM courses")->fetch_row()[0];

$pageTitle = 'Dashboard Admin';
$activePage = 'home';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalStudent ?></div>
            <div class="stat-label">Mahasiswa</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon cyan"><i class="fas fa-chalkboard-teacher"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalLecturer ?></div>
            <div class="stat-label">Dosen</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fas fa-book"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalCourse ?></div>
            <div class="stat-label">Mata Kuliah</div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>