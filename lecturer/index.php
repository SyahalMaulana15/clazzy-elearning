<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('dosen');

$db = getDB();
$userId = $_SESSION['user_id'];

// Statistik: Total Mata Kuliah yang diampu
$stmt = $db->prepare("SELECT COUNT(*) as total FROM courses WHERE lecturer_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalCourses = $stmt->get_result()->fetch_assoc()['total'];

// Statistik: Total Mahasiswa di semua kelas
$stmt = $db->prepare("SELECT COUNT(DISTINCT e.student_id) as total FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE c.lecturer_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalStudents = $stmt->get_result()->fetch_assoc()['total'];

$pageTitle = 'Dashboard Dosen';
$activePage = 'home';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-chalkboard"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalCourses ?></div>
            <div class="stat-label">Mata Kuliah</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= $totalStudents ?></div>
            <div class="stat-label">Total Mahasiswa</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Mata Kuliah Anda</div>
    </div>
    <div class="card-body">
        <p>Gunakan menu samping untuk mengelola Tugas dan Materi kuliah.</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>