<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('dosen');

$pageTitle = 'Forum Diskusi';
$activePage = 'forum';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header"><div class="card-title">Diskusi Aktif</div></div>
    <div class="card-body">
        <p>Dosen dapat memantau dan membalas diskusi mahasiswa di sini.</p>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>