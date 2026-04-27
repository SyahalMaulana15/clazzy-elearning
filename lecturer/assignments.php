<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('dosen');

$db = getDB();
$userId = $_SESSION['user_id'];

// Ambil daftar mata kuliah milik dosen
$stmt = $db->prepare("SELECT id, name, code FROM courses WHERE lecturer_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manajemen Tugas';
$activePage = 'assignments';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Tugas Kuliah</div>
        <button class="btn btn-sm btn-primary" onclick="alert('Fitur Tambah Tugas')">
            <i class="fas fa-plus"></i> Tambah Tugas
        </button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Mata Kuliah</th>
                    <th>Judul Tugas</th>
                    <th>Deadline</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4" class="text-center">Belum ada data tugas.</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>