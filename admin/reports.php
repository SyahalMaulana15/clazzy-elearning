<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$pageTitle = 'Laporan Sistem';
$activePage = 'reports';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header"><div class="card-title">Statistik Laporan</div></div>
    <div class="card-body">
        <p>Halaman ini menampilkan grafik pertumbuhan user dan aktivitas kuliah.</p>
        <div class="chart-container">
            <canvas id="reportChart"></canvas>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>