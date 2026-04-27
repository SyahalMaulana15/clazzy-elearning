<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('dosen');

$user = getCurrentUser();

$pageTitle = 'Profil Saya';
$activePage = 'profile';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-body text-center">
        <div class="profile-avatar-lg" style="margin: 0 auto 20px;"><?= strtoupper(substr($user['name'], 0, 1)) ?></div>
        <h2 class="mb-1"><?= sanitize($user['name']) ?></h2>
        <p class="text-muted">NIP: <?= $user['nip'] ?? '-' ?></p>
        <span class="badge badge-primary">Dosen Utama</span>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>