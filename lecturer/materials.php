<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('dosen');

$pageTitle = 'Manajemen Materi';
$activePage = 'materials';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Materi Pembelajaran</div>
        <button class="btn btn-sm btn-primary"><i class="fas fa-upload"></i> Upload Materi</button>
    </div>
    <div class="card-body">
        <div class="empty-state">
            <i class="fas fa-book-open"></i>
            <p>Belum ada materi yang diunggah.</p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>