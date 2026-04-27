<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];

// Enrolled courses
$stmt = $db->prepare("
    SELECT c.*, u.name as lecturer_name,
        (SELECT COUNT(*) FROM assignments a WHERE a.course_id = c.id) as total_assignments,
        (SELECT COUNT(*) FROM submissions s JOIN assignments a ON s.assignment_id = a.id WHERE a.course_id = c.id AND s.student_id = ?) as submitted_count
    FROM courses c
    JOIN enrollments e ON e.course_id = c.id
    LEFT JOIN users u ON u.id = c.lecturer_id
    WHERE e.student_id = ? AND c.is_active = 1
");
$stmt->bind_param("ii", $userId, $userId);
$stmt->execute();
$courses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Upcoming assignments
$stmt = $db->prepare("
    SELECT a.*, c.name as course_name, c.code as course_code,
        (SELECT id FROM submissions WHERE assignment_id = a.id AND student_id = ?) as submission_id
    FROM assignments a
    JOIN courses c ON c.id = a.course_id
    JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
    WHERE a.due_date >= NOW()
    ORDER BY a.due_date ASC LIMIT 5
");
$stmt->bind_param("ii", $userId, $userId);
$stmt->execute();
$upcomingAssignments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Recent materials
$stmt = $db->prepare("
    SELECT m.*, c.name as course_name, c.code as course_code
    FROM materials m
    JOIN courses c ON c.id = m.course_id
    JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
    ORDER BY m.created_at DESC LIMIT 5
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$recentMaterials = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Stats
$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM enrollments WHERE student_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$totalCourses = $stmt->get_result()->fetch_assoc()['cnt'];

$stmt = $db->prepare("SELECT COUNT(*) as cnt FROM submissions s JOIN assignments a ON s.assignment_id = a.id JOIN enrollments e ON e.course_id = a.course_id WHERE e.student_id = ? AND s.student_id = ?");
$stmt->bind_param("ii", $userId, $userId);
$stmt->execute();
$totalSubmitted = $stmt->get_result()->fetch_assoc()['cnt'];

$stmt = $db->prepare("SELECT AVG(s.score) as avg FROM submissions s WHERE s.student_id = ? AND s.score IS NOT NULL");
$stmt->bind_param("i", $userId);
$stmt->execute();
$avgScore = round($stmt->get_result()->fetch_assoc()['avg'] ?? 0, 1);

// Announcements
$stmt = $db->prepare("SELECT * FROM announcements WHERE target_role IN ('all','mahasiswa') ORDER BY created_at DESC LIMIT 3");
$stmt->execute();
$announcements = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Beranda';
$activePage = 'home';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(108,60,225,0.12);color:#6c3ce1;">
      <i class="fas fa-book"></i>
    </div>
    <div class="stat-info">
      <div class="stat-value"><?= $totalCourses ?></div>
      <div class="stat-label">Mata Kuliah</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(16,185,129,0.12);color:#10b981;">
      <i class="fas fa-check-circle"></i>
    </div>
    <div class="stat-info">
      <div class="stat-value"><?= $totalSubmitted ?></div>
      <div class="stat-label">Tugas Dikumpulkan</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(245,158,11,0.12);color:#f59e0b;">
      <i class="fas fa-star"></i>
    </div>
    <div class="stat-info">
      <div class="stat-value"><?= $avgScore ?></div>
      <div class="stat-label">Rata-rata Nilai</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(239,68,68,0.12);color:#ef4444;">
      <i class="fas fa-clock"></i>
    </div>
    <div class="stat-info">
      <div class="stat-value"><?= count($upcomingAssignments) ?></div>
      <div class="stat-label">Tugas Mendatang</div>
    </div>
  </div>
</div>

<div class="grid-2">
  <!-- Upcoming Assignments -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-tasks"></i> Tugas Mendatang</div>
      <a href="<?= BASE_URL ?>/student/assignments/" class="btn btn-sm btn-outline">Lihat Semua</a>
    </div>
    <div class="card-body" style="padding:0;">
      <?php if (empty($upcomingAssignments)): ?>
        <div class="empty-state" style="padding:32px;">
          <i class="fas fa-check-double"></i>
          <p>Tidak ada tugas mendatang</p>
        </div>
      <?php else: ?>
        <?php foreach ($upcomingAssignments as $a): ?>
          <div class="list-item">
            <div class="list-item-icon" style="background:<?= isOverdue($a['due_date']) ? 'rgba(239,68,68,0.12)' : 'rgba(108,60,225,0.12)' ?>;color:<?= isOverdue($a['due_date']) ? '#ef4444' : '#6c3ce1' ?>;">
              <i class="fas fa-file-alt"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title"><?= sanitize($a['title']) ?></div>
              <div class="list-item-sub"><?= sanitize($a['course_code']) ?> · <?= formatDate($a['due_date'], 'd M Y H:i') ?></div>
            </div>
            <div>
              <?php if ($a['submission_id']): ?>
                <span class="badge-status success">Dikumpulkan</span>
              <?php elseif (isOverdue($a['due_date'])): ?>
                <span class="badge-status danger">Terlambat</span>
              <?php else: ?>
                <span class="badge-status warning">Belum</span>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- Announcements -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-bullhorn"></i> Pengumuman</div>
    </div>
    <div class="card-body" style="padding:0;">
      <?php if (empty($announcements)): ?>
        <div class="empty-state" style="padding:32px;"><i class="fas fa-bullhorn"></i><p>Belum ada pengumuman</p></div>
      <?php else: ?>
        <?php foreach ($announcements as $ann): ?>
          <div class="list-item">
            <div class="list-item-icon" style="background:rgba(6,182,212,0.12);color:#06b6d4;">
              <i class="fas fa-megaphone"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title"><?= sanitize($ann['title']) ?></div>
              <div class="list-item-sub"><?= formatDate($ann['created_at']) ?></div>
              <div style="font-size:13px;color:var(--gray-600);margin-top:4px;line-height:1.5;"><?= nl2br(sanitize(substr($ann['content'],0,100))) ?>...</div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Enrolled Courses -->
<div class="card" style="margin-top:24px;">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-graduation-cap"></i> Mata Kuliah Saya</div>
  </div>
  <div class="courses-grid">
    <?php foreach ($courses as $c): ?>
      <?php
        $progress = $c['total_assignments'] > 0 ? round(($c['submitted_count'] / $c['total_assignments']) * 100) : 0;
        $colors = ['#6c3ce1','#06b6d4','#10b981','#f59e0b','#ef4444'];
        $color = $colors[$c['id'] % count($colors)];
      ?>
      <div class="course-card" style="border-top:4px solid <?= $color ?>;">
        <div class="course-code" style="color:<?= $color ?>;"><?= sanitize($c['code']) ?></div>
        <div class="course-name"><?= sanitize($c['name']) ?></div>
        <div class="course-lecturer"><i class="fas fa-user-tie"></i> <?= sanitize($c['lecturer_name'] ?? '-') ?></div>
        <div class="course-meta">
          <span><i class="fas fa-layer-group"></i> <?= $c['credits'] ?> SKS</span>
          <span><i class="fas fa-tasks"></i> <?= $c['submitted_count'] ?>/<?= $c['total_assignments'] ?> tugas</span>
        </div>
        <div class="progress-wrap">
          <div class="progress-bar-bg">
            <div class="progress-bar-fill" style="width:<?= $progress ?>%;background:<?= $color ?>;"></div>
          </div>
          <span class="progress-pct"><?= $progress ?>%</span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- Recent Materials -->
<div class="card" style="margin-top:24px;">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-book-open"></i> Materi Terbaru</div>
    <a href="<?= BASE_URL ?>/student/materials/" class="btn btn-sm btn-outline">Lihat Semua</a>
  </div>
  <div class="card-body" style="padding:0;">
    <?php if (empty($recentMaterials)): ?>
      <div class="empty-state" style="padding:32px;"><i class="fas fa-book"></i><p>Belum ada materi</p></div>
    <?php else: ?>
      <?php foreach ($recentMaterials as $m): ?>
        <div class="list-item">
          <div class="list-item-icon" style="background:rgba(16,185,129,0.12);color:#10b981;">
            <i class="fas fa-file-pdf"></i>
          </div>
          <div class="list-item-content">
            <div class="list-item-title"><?= sanitize($m['title']) ?></div>
            <div class="list-item-sub"><?= sanitize($m['course_code']) ?> · <?= formatDate($m['created_at']) ?></div>
          </div>
          <a href="<?= BASE_URL ?>/student/materials/?course=<?= $m['course_id'] ?>" class="btn btn-sm btn-outline">
            <i class="fas fa-eye"></i>
          </a>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>