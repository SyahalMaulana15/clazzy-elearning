<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];
$courseFilter = $_GET['course'] ?? 'all';

$stmt = $db->prepare("SELECT c.id, c.name, c.code FROM courses c JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ? AND c.is_active = 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$enrolledCourses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$whereExtra = '';
$params = [$userId];
$types = "i";
if ($courseFilter !== 'all') {
    $whereExtra = " AND c.id = ?";
    $params[] = (int)$courseFilter;
    $types .= "i";
}

$stmt = $db->prepare("
    SELECT m.*, c.name as course_name, c.code as course_code, u.name as uploader_name,
        (SELECT COUNT(*) FROM material_downloads md WHERE md.material_id = m.id) as download_count
    FROM materials m
    JOIN courses c ON c.id = m.course_id
    JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
    LEFT JOIN users u ON u.id = m.uploaded_by
    WHERE 1=1 $whereExtra
    ORDER BY m.created_at DESC
");
$stmt->bind_param($types, ...$params);
$stmt->execute();
$materials = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Group by course
$grouped = [];
foreach ($materials as $m) {
    $grouped[$m['course_code']][] = $m;
}

$pageTitle = 'Materi';
$activePage = 'materials';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-book-open"></i> Materi Pembelajaran</div>
    <select onchange="location.href='?course='+this.value" class="form-control form-control-sm" style="width:auto;">
      <option value="all">Semua Mata Kuliah</option>
      <?php foreach ($enrolledCourses as $ec): ?>
        <option value="<?= $ec['id'] ?>" <?= $courseFilter == $ec['id'] ? 'selected' : '' ?>><?= sanitize($ec['code']) ?> - <?= sanitize($ec['name']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<?php if (empty($materials)): ?>
  <div class="card"><div class="empty-state" style="padding:64px;"><i class="fas fa-book"></i><p>Belum ada materi tersedia</p></div></div>
<?php else: ?>
  <?php foreach ($grouped as $courseCode => $mats): ?>
    <div class="card" style="margin-top:20px;">
      <div class="card-header">
        <div class="card-title">
          <span class="course-badge" style="background:rgba(108,60,225,0.1);color:#6c3ce1;padding:4px 10px;border-radius:6px;font-size:13px;margin-right:8px;"><?= $courseCode ?></span>
          <?= sanitize($mats[0]['course_name']) ?>
        </div>
        <span class="text-muted"><?= count($mats) ?> materi</span>
      </div>
      <div class="materials-grid">
        <?php foreach ($mats as $m):
          $icons = ['pdf'=>'fa-file-pdf','doc'=>'fa-file-word','docx'=>'fa-file-word','ppt'=>'fa-file-powerpoint','pptx'=>'fa-file-powerpoint','mp4'=>'fa-file-video','mp3'=>'fa-file-audio'];
          $ext = strtolower($m['file_type'] ?? 'pdf');
          $icon = $icons[$ext] ?? 'fa-file-alt';
          $iconColors = ['pdf'=>'#ef4444','doc'=>'#3b82f6','docx'=>'#3b82f6','ppt'=>'#f59e0b','pptx'=>'#f59e0b','mp4'=>'#8b5cf6','mp3'=>'#8b5cf6'];
          $iconColor = $iconColors[$ext] ?? '#6c3ce1';
        ?>
          <div class="material-card">
            <div class="material-icon" style="color:<?= $iconColor ?>;">
              <i class="fas <?= $icon ?>"></i>
            </div>
            <div class="material-content">
              <div class="material-title"><?= sanitize($m['title']) ?></div>
              <div class="material-desc"><?= sanitize($m['description'] ?? '') ?></div>
              <div class="material-meta">
                <span><i class="fas fa-user"></i> <?= sanitize($m['uploader_name']) ?></span>
                <span><i class="fas fa-calendar"></i> <?= formatDate($m['created_at']) ?></span>
                <span><i class="fas fa-download"></i> <?= $m['download_count'] ?> unduhan</span>
              </div>
            </div>
            <?php if ($m['file_path']): ?>
              <a href="<?= BASE_URL ?>/student/materials/download.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-primary">
                <i class="fas fa-download"></i> Unduh
              </a>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>