<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);

$stmt = $db->prepare("SELECT m.* FROM materials m JOIN enrollments e ON e.course_id = m.course_id WHERE m.id = ? AND e.student_id = ?");
$stmt->bind_param("ii", $id, $userId);
$stmt->execute();
$material = $stmt->get_result()->fetch_assoc();

if (!$material) { die('Akses ditolak.'); }

// Log download
$stmt2 = $db->prepare("INSERT IGNORE INTO material_downloads (material_id, student_id) VALUES (?,?)");
$stmt2->bind_param("ii", $id, $userId);
$stmt2->execute();

// Serve file
$filePath = UPLOAD_PATH . $material['file_path'];
if (file_exists($filePath)) {
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
} else {
    // File not found on disk (demo mode) — redirect with notice
    header('Location: ' . BASE_URL . '/student/materials/?msg=notfound');
    exit;
}
?>