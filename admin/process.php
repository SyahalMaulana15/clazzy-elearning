<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$db = getDB();
$action = $_GET['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'add_user') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'];
        $id_num = $_POST['id_num']; // NIM atau NIP
        
        $col = ($role === 'mahasiswa') ? 'nim' : 'nip';
        $stmt = $db->prepare("INSERT INTO users (name, email, password, role, $col, is_active) VALUES (?, ?, ?, ?, ?, 1)");
        $stmt->bind_param("sssss", $name, $email, $password, $role, $id_num);
        
        if ($stmt->execute()) header("Location: " . $_SERVER['HTTP_REFERER']);
    }

    if ($action === 'add_course') {
        $code = $_POST['code'];
        $name = $_POST['name'];
        $lecturer_id = $_POST['lecturer_id'];
        
        $stmt = $db->prepare("INSERT INTO courses (code, name, lecturer_id, is_active) VALUES (?, ?, ?, 1)");
        $stmt->bind_param("ssi", $code, $name, $lecturer_id);
        
        if ($stmt->execute()) header("Location: courses.php");
    }

    if ($action === 'add_announcement') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    // Ambil ID admin yang sedang login dari session
    $created_by = $_SESSION['user_id']; 
    
    // Sesuaikan query dengan kolom yang diminta database (title, content, created_by, created_at)
    $stmt = $db->prepare("INSERT INTO announcements (title, content, created_by, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("ssi", $title, $content, $created_by);
    
    if ($stmt->execute()) {
        header("Location: announcements.php");
    } else {
        echo "Error: " . $stmt->error;
    }
    exit;
}
}