<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];

// --- LOGIKA BACKEND ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'new_thread') {
        $courseId = (int)$_POST['course_id'];
        $title = sanitize($_POST['title']);
        $content = sanitize($_POST['content']);
        
        $check = $db->prepare("SELECT id FROM enrollments WHERE student_id = ? AND course_id = ?");
        $check->bind_param("ii", $userId, $courseId);
        $check->execute();
        
        if ($check->get_result()->fetch_assoc()) {
            $ins = $db->prepare("INSERT INTO forums (course_id, user_id, title, content, created_at) VALUES (?,?,?,?, NOW())");
            $ins->bind_param("iiss", $courseId, $userId, $title, $content);
            $ins->execute();
            header("Location: forum.php?msg=created");
            exit;
        }
    }
}

// --- DATA FETCHING ---
// Ambil daftar mata kuliah (Prepare Statement)
$stmtCourses = $db->prepare("SELECT c.id, c.name, c.code FROM courses c JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ?");
$stmtCourses->bind_param("i", $userId);
$stmtCourses->execute();
$courses = $stmtCourses->get_result()->fetch_all(MYSQLI_ASSOC);

$threadId = (int)($_GET['thread'] ?? 0);
$threads = [];

if (!$threadId) {
    // FIX: Gunakan prepare() agar get_result() bisa dipanggil tanpa error
    $stmtThreads = $db->prepare("
        SELECT f.*, u.name as author_name, c.code as course_code 
        FROM forums f 
        JOIN users u ON u.id = f.user_id 
        JOIN courses c ON c.id = f.course_id 
        ORDER BY f.created_at DESC
    ");
    $stmtThreads->execute();
    $threads = $stmtThreads->get_result()->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = 'Forum Diskusi';
$activePage = 'forum';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Diskusi Mahasiswa</div>
        <button type="button" class="btn btn-primary btn-sm" id="btnBukaDiskusi">
            <i class="fas fa-plus"></i> Diskusi Baru
        </button>
    </div>
    <div class="card-body">
        <?php if(empty($threads) && !$threadId): ?>
            <p class="text-center">Belum ada diskusi.</p>
        <?php else: ?>
            <?php foreach($threads as $t): ?>
                <div class="forum-thread-item" style="border-bottom:1px solid #eee; padding:10px 0;">
                    <a href="?thread=<?= $t['id'] ?>" style="font-weight:bold; color:var(--primary);"><?= sanitize($t['title']) ?></a>
                    <br><small><?= sanitize($t['course_code']) ?> | Oleh <?= sanitize($t['author_name']) ?></small>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<div id="modalDiskusiBaru" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:99999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:white; width:100%; max-width:500px; border-radius:12px; overflow:hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        <div style="padding:15px 20px; border-bottom:1px solid #eee; display:flex; justify-content:space-between; align-items:center;">
            <h3 style="margin:0; font-size:18px;">Buat Diskusi Baru</h3>
            <button type="button" id="btnTutupModal" style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
        </div>
        <form method="POST" style="padding:20px;">
            <input type="hidden" name="action" value="new_thread">
            <div class="form-group mb-3">
                <label style="display:block; margin-bottom:5px; font-weight:600; color:#333;">Mata Kuliah</label>
                <select name="course_id" class="form-control" style="color:#333 !important; background:white; border:1px solid #ccc;" required>
                    <option value="">-- Pilih Mata Kuliah --</option>
                    <?php foreach($courses as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= sanitize($c['code']) ?> - <?= sanitize($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group mb-3">
                <label style="display:block; margin-bottom:5px; font-weight:600; color:#333;">Judul</label>
                <input type="text" name="title" class="form-control" style="color:#333 !important; background:white; border:1px solid #ccc;" required>
            </div>
            <div class="form-group mb-3">
                <label style="display:block; margin-bottom:5px; font-weight:600; color:#333;">Isi Pesan</label>
                <textarea name="content" class="form-control" rows="4" style="color:#333 !important; background:white; border:1px solid #ccc;" required></textarea>
            </div>
            <div style="text-align:right; margin-top:20px;">
                <button type="submit" class="btn btn-primary">Kirim Diskusi</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modalDiskusiBaru');
    const btnBuka = document.getElementById('btnBukaDiskusi');
    const btnTutup = document.getElementById('btnTutupModal');

    if(btnBuka) {
        btnBuka.onclick = function() {
            modal.style.display = 'flex';
        }
    }

    if(btnTutup) {
        btnTutup.onclick = function() {
            modal.style.display = 'none';
        }
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>