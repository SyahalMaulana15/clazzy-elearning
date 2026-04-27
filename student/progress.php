<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];

// Per-course stats
$stmt = $db->prepare("
    SELECT c.id, c.name, c.code, c.credits,
        COUNT(DISTINCT a.id) as total_assignments,
        COUNT(DISTINCT s.id) as submitted,
        AVG(CASE WHEN s.score IS NOT NULL THEN s.score END) as avg_score
    FROM courses c
    JOIN enrollments e ON e.course_id = c.id AND e.student_id = ?
    LEFT JOIN assignments a ON a.course_id = c.id
    LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
    GROUP BY c.id
");
$stmt->bind_param("ii", $userId, $userId);
$stmt->execute();
$courseStats = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// All graded submissions with scores
$stmt = $db->prepare("
    SELECT s.score, s.submitted_at, a.title as assignment_title, a.max_score, c.name as course_name, c.code as course_code
    FROM submissions s
    JOIN assignments a ON a.id = s.assignment_id
    JOIN courses c ON c.id = a.course_id
    WHERE s.student_id = ? AND s.score IS NOT NULL
    ORDER BY s.graded_at DESC
");
$stmt->bind_param("i", $userId);
$stmt->execute();
$gradedSubmissions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Overall stats
$totalAssignments = array_sum(array_column($courseStats, 'total_assignments'));
$totalSubmitted = array_sum(array_column($courseStats, 'submitted'));
$overallAvg = count($gradedSubmissions) > 0 ? round(array_sum(array_column($gradedSubmissions, 'score')) / count($gradedSubmissions), 1) : 0;

// Chart data
$chartLabels = array_map(fn($c) => $c['code'], $courseStats);
$chartScores = array_map(fn($c) => round($c['avg_score'] ?? 0, 1), $courseStats);

$pageTitle = 'Progress Belajar';
$activePage = 'progress';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(108,60,225,0.12);color:#6c3ce1;"><i class="fas fa-book"></i></div>
    <div class="stat-info"><div class="stat-value"><?= count($courseStats) ?></div><div class="stat-label">Mata Kuliah Aktif</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(16,185,129,0.12);color:#10b981;"><i class="fas fa-check-circle"></i></div>
    <div class="stat-info"><div class="stat-value"><?= $totalSubmitted ?>/<?= $totalAssignments ?></div><div class="stat-label">Tugas Dikumpulkan</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(245,158,11,0.12);color:#f59e0b;"><i class="fas fa-star"></i></div>
    <div class="stat-info"><div class="stat-value"><?= $overallAvg ?></div><div class="stat-label">Rata-rata Nilai</div></div>
  </div>
  <div class="stat-card">
    <div class="stat-icon" style="background:rgba(6,182,212,0.12);color:#06b6d4;"><i class="fas fa-percentage"></i></div>
    <div class="stat-info"><div class="stat-value"><?= $totalAssignments > 0 ? round(($totalSubmitted/$totalAssignments)*100) : 0 ?>%</div><div class="stat-label">Completion Rate</div></div>
  </div>
</div>

<div class="grid-2">
  <!-- Chart -->
  <div class="card">
    <div class="card-header"><div class="card-title"><i class="fas fa-chart-bar"></i> Rata-rata Nilai per Mata Kuliah</div></div>
    <div class="card-body">
      <canvas id="scoreChart" height="250"></canvas>
    </div>
  </div>

  <!-- Per course breakdown -->
  <div class="card">
    <div class="card-header"><div class="card-title"><i class="fas fa-table"></i> Rincian per Mata Kuliah</div></div>
    <div class="card-body" style="padding:0;">
      <?php foreach ($courseStats as $cs):
        $pct = $cs['total_assignments'] > 0 ? round(($cs['submitted']/$cs['total_assignments'])*100) : 0;
        $avg = round($cs['avg_score'] ?? 0, 1);
        $color = $avg >= 80 ? '#10b981' : ($avg >= 60 ? '#f59e0b' : '#ef4444');
      ?>
        <div class="list-item" style="flex-direction:column;align-items:flex-start;padding:16px 20px;">
          <div style="display:flex;justify-content:space-between;width:100%;margin-bottom:8px;">
            <div>
              <span style="font-weight:600;"><?= sanitize($cs['code']) ?></span>
              <span style="color:var(--gray-500);font-size:13px;margin-left:8px;"><?= sanitize($cs['name']) ?></span>
            </div>
            <span style="font-weight:700;color:<?= $color ?>;"><?= $avg > 0 ? $avg : '-' ?></span>
          </div>
          <div style="display:flex;align-items:center;gap:8px;width:100%;">
            <div class="progress-bar-bg" style="flex:1;">
              <div class="progress-bar-fill" style="width:<?= $pct ?>%;background:#6c3ce1;"></div>
            </div>
            <span style="font-size:12px;color:var(--gray-500);width:80px;text-align:right;"><?= $cs['submitted'] ?>/<?= $cs['total_assignments'] ?> tugas</span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- Graded submissions history -->
<div class="card" style="margin-top:24px;">
  <div class="card-header"><div class="card-title"><i class="fas fa-history"></i> Riwayat Penilaian</div></div>
  <?php if (empty($gradedSubmissions)): ?>
    <div class="empty-state" style="padding:48px;"><i class="fas fa-chart-pie"></i><p>Belum ada penilaian</p></div>
  <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="data-table">
        <thead><tr><th>Mata Kuliah</th><th>Judul Tugas</th><th>Nilai</th><th>Maks</th><th>Persentase</th><th>Tanggal</th></tr></thead>
        <tbody>
          <?php foreach ($gradedSubmissions as $gs):
            $pct = round(($gs['score']/$gs['max_score'])*100);
            $color = $pct >= 80 ? '#10b981' : ($pct >= 60 ? '#f59e0b' : '#ef4444');
          ?>
            <tr>
              <td><span class="badge-status info"><?= sanitize($gs['course_code']) ?></span></td>
              <td><?= sanitize($gs['assignment_title']) ?></td>
              <td style="font-weight:700;color:<?= $color ?>;"><?= $gs['score'] ?></td>
              <td><?= $gs['max_score'] ?></td>
              <td>
                <div style="display:flex;align-items:center;gap:8px;">
                  <div class="progress-bar-bg" style="width:80px;"><div class="progress-bar-fill" style="width:<?= $pct ?>%;background:<?= $color ?>;"></div></div>
                  <span style="font-size:12px;"><?= $pct ?>%</span>
                </div>
              </td>
              <td><?= formatDate($gs['submitted_at']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
const ctx = document.getElementById('scoreChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: <?= json_encode($chartLabels) ?>,
    datasets: [{
      label: 'Rata-rata Nilai',
      data: <?= json_encode($chartScores) ?>,
      backgroundColor: 'rgba(108,60,225,0.7)',
      borderColor: '#6c3ce1',
      borderWidth: 2,
      borderRadius: 6
    }]
  },
  options: {
    responsive: true,
    scales: { y: { beginAtZero: true, max: 100 } },
    plugins: { legend: { display: false } }
  }
});
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>