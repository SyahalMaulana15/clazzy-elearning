<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];
$filter = $_GET['status'] ?? 'all';
$courseFilter = $_GET['course'] ?? 'all';

// Get enrolled courses for filter
$stmt = $db->prepare("SELECT c.id, c.name, c.code FROM courses c JOIN enrollments e ON e.course_id = c.id WHERE e.student_id = ? AND c.is_active = 1");
$stmt->bind_param("i", $userId);
$stmt->execute();
$enrolledCourses = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Build query
$whereExtra = '';
$params = [$userId, $userId];
$types = "ii";
if ($courseFilter !== 'all') {
    $whereExtra .= " AND c.id = ?";
    $params[] = (int)$courseFilter;
    $types .= "i";
}

$stmt = $db->prepare("
    SELECT a.*, c.name as course_name, c.code as course_code,
        s.id as submission_id, s.score, s.status as sub_status, s.submitted_at, s.feedback
    FROM assignments a
    JOIN courses c ON c.id = a.course_id
    JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
    LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
    WHERE 1=1 $whereExtra
    ORDER BY a.due_date ASC
");
$stmt->bind_param($types, ...$params);
$stmt->execute();
$allAssignments = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Filter by status
$assignments = array_filter($allAssignments, function($a) use ($filter) {
    if ($filter === 'all') return true;
    if ($filter === 'pending') return !$a['submission_id'] && !isOverdue($a['due_date']);
    if ($filter === 'submitted') return $a['submission_id'] && $a['sub_status'] !== 'graded';
    if ($filter === 'graded') return $a['sub_status'] === 'graded';
    if ($filter === 'overdue') return !$a['submission_id'] && isOverdue($a['due_date']);
    return true;
});

// Handle submission
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'submit') {
    $assignId = (int)$_POST['assignment_id'];
    $notes = sanitize($_POST['notes'] ?? '');
    $filePath = null;

    if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {
        $filePath = uploadFile($_FILES['file'], 'submissions');
    }

    $isLate = false;
    $stmtA = $db->prepare("SELECT due_date FROM assignments WHERE id = ?");
    $stmtA->bind_param("i", $assignId);
    $stmtA->execute();
    $aData = $stmtA->get_result()->fetch_assoc();
    if ($aData) $isLate = isOverdue($aData['due_date']);
    $status = $isLate ? 'late' : 'submitted';

    $stmtS = $db->prepare("INSERT INTO submissions (assignment_id, student_id, file_path, notes, status) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE file_path=VALUES(file_path), notes=VALUES(notes), status=VALUES(status), submitted_at=NOW()");
    $stmtS->bind_param("iisss", $assignId, $userId, $filePath, $notes, $status);
    if ($stmtS->execute()) {
        $msg = 'success';
        header("Location: " . BASE_URL . "/student/assignments/?msg=submitted");
        exit;
    }
}

$pageTitle = 'Tugas';
$activePage = 'assignments';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if (isset($_GET['msg'])): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Tugas berhasil dikumpulkan!</div>
<?php endif; ?>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-tasks"></i> Daftar Tugas</div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <!-- Course filter -->
      <select onchange="location.href='?course='+this.value+'&status=<?= $filter ?>'" class="form-control form-control-sm" style="width:auto;">
        <option value="all">Semua Mata Kuliah</option>
        <?php foreach ($enrolledCourses as $ec): ?>
          <option value="<?= $ec['id'] ?>" <?= $courseFilter == $ec['id'] ? 'selected' : '' ?>><?= sanitize($ec['code']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>

  <!-- Status tabs -->
  <div class="filter-group" style="margin-bottom: 20px; display: flex; gap: 8px; flex-wrap: wrap;">
    <a href="?status=all" class="btn btn-sm <?= ($status == 'all') ? 'btn-primary' : 'btn-outline' ?>">Semua</a>
    <a href="?status=pending" class="btn btn-sm <?= ($status == 'pending') ? 'btn-primary' : 'btn-outline' ?>">Belum Dikumpul</a>
    <a href="?status=submitted" class="btn btn-sm <?= ($status == 'submitted') ? 'btn-primary' : 'btn-outline' ?>">Dikumpulkan</a>
    <a href="?status=graded" class="btn btn-sm <?= ($status == 'graded') ? 'btn-primary' : 'btn-outline' ?>">Dinilai</a>
    <a href="?status=late" class="btn btn-sm <?= ($status == 'late') ? 'btn-primary' : 'btn-outline' ?>">Terlambat</a>
</div>

  <div class="card-body" style="padding:0;">
    <?php if (empty($assignments)): ?>
      <div class="empty-state" style="padding:48px;">
        <i class="fas fa-clipboard-check"></i>
        <p>Tidak ada tugas dengan status ini</p>
      </div>
    <?php else: ?>
      <?php foreach ($assignments as $a): ?>
        <?php
          $statusLabel = 'Belum';
          $statusClass = 'warning';
          if ($a['sub_status'] === 'graded') { $statusLabel = 'Dinilai'; $statusClass = 'success'; }
          elseif ($a['submission_id']) { $statusLabel = 'Dikumpulkan'; $statusClass = 'info'; }
          elseif (isOverdue($a['due_date'])) { $statusLabel = 'Terlambat'; $statusClass = 'danger'; }
        ?>
        <div class="assignment-item">
          <div class="assignment-header">
            <div>
              <div class="assignment-course"><?= sanitize($a['course_code']) ?> · <?= sanitize($a['course_name']) ?></div>
              <div class="assignment-title"><?= sanitize($a['title']) ?></div>
            </div>
            <span class="badge-status <?= $statusClass ?>"><?= $statusLabel ?></span>
          </div>
          <div class="assignment-body">
            <p style="color:var(--gray-600);font-size:14px;margin:0 0 12px;"><?= nl2br(sanitize($a['description'] ?? '')) ?></p>
            <div class="assignment-meta">
              <span><i class="fas fa-calendar-alt"></i> Tenggat: <?= formatDate($a['due_date'], 'd M Y H:i') ?></span>
              <span><i class="fas fa-star"></i> Nilai Maks: <?= $a['max_score'] ?></span>
              <?php if ($a['score'] !== null): ?>
                <span style="color:#10b981;font-weight:600;"><i class="fas fa-check-circle"></i> Nilai: <?= $a['score'] ?></span>
              <?php endif; ?>
            </div>
            <?php if ($a['feedback']): ?>
              <div class="feedback-box"><i class="fas fa-comment-dots"></i> <strong>Feedback:</strong> <?= sanitize($a['feedback']) ?></div>
            <?php endif; ?>
          </div>
          <?php if (!$a['submission_id']): ?>
            <div class="assignment-footer">
              <button class="btn btn-primary btn-sm" onclick="openSubmitModal(<?= $a['id'] ?>, '<?= addslashes(sanitize($a['title'])) ?>')">
                <i class="fas fa-upload"></i> Kumpulkan Tugas
              </button>
            </div>
          <?php elseif ($a['sub_status'] !== 'graded'): ?>
            <div class="assignment-footer">
              <span style="color:var(--gray-500);font-size:13px;"><i class="fas fa-clock"></i> Dikumpulkan <?= formatDate($a['submitted_at']) ?> — Menunggu penilaian</span>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Submit Modal -->
<div class="modal-overlay" id="submitModal" style="display:none;">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-upload"></i> Kumpulkan Tugas</div>
      <button class="modal-close" onclick="closeModal('submitModal')">&times;</button>
    </div>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="action" value="submit">
      <input type="hidden" name="assignment_id" id="submitAssignId">
      <div class="modal-body">
        <p id="submitAssignTitle" style="font-weight:600;margin-bottom:16px;color:var(--gray-800);"></p>
        <div class="form-group">
          <label>File Tugas</label>
          <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx,.zip,.rar,.py,.txt">
          <small class="text-muted">Format: PDF, DOC, ZIP, PY, TXT (maks 10MB)</small>
        </div>
        <div class="form-group">
          <label>Catatan (opsional)</label>
          <textarea name="notes" class="form-control" rows="3" placeholder="Catatan untuk dosen..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('submitModal')">Batal</button>
        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Kumpulkan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openSubmitModal(id, title) {
  document.getElementById('submitAssignId').value = id;
  document.getElementById('submitAssignTitle').textContent = title;
  document.getElementById('submitModal').style.display = 'flex';
}
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>