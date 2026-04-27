<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('dosen');

$db = getDB();
$lecturerId = $_SESSION['user_id'];

// 1. Ambil daftar mata kuliah yang diampu dosen ini
$stmtCourses = $db->prepare("SELECT id, name, code FROM courses WHERE lecturer_id = ? AND is_active = 1");
$stmtCourses->bind_param("i", $lecturerId);
$stmtCourses->execute();
$myCourses = $stmtCourses->get_result()->fetch_all(MYSQLI_ASSOC);

// Tentukan mata kuliah yang sedang dipilih (default ke mata kuliah pertama)
$selectedCourse = (int)($_GET['course_id'] ?? ($myCourses[0]['id'] ?? 0));

// 2. Ambil daftar mahasiswa yang sudah terdaftar di mata kuliah terpilih
$enrolledStudents = [];
if ($selectedCourse > 0) {
    $stmtEnrolled = $db->prepare("
        SELECT u.id, u.name, u.nim, u.email 
        FROM users u 
        JOIN enrollments e ON u.id = e.student_id 
        WHERE e.course_id = ?
    ");
    $stmtEnrolled->bind_param("i", $selectedCourse);
    $stmtEnrolled->execute();
    $enrolledStudents = $stmtEnrolled->get_result()->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = 'Kelola Mahasiswa';
$activePage = 'students';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Manajemen Mahasiswa Per Kelas</div>
        <?php if ($selectedCourse > 0): ?>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambahSiswa').style.display='flex'">
            <i class="fas fa-user-plus"></i> Tambah Mahasiswa ke Kelas
        </button>
        <?php endif; ?>
    </div>
    <div class="card-body">
        <div class="filter-group mb-4">
            <form method="GET" id="filterForm">
                <label class="form-label">Pilih Mata Kuliah Anda:</label>
                <select name="course_id" class="form-select" onchange="this.form.submit()" style="max-width: 300px;">
                    <?php if (empty($myCourses)): ?>
                        <option value="">Anda belum mengampu mata kuliah</option>
                    <?php else: ?>
                        <?php foreach ($myCourses as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $selectedCourse == $c['id'] ? 'selected' : '' ?>>
                                <?= sanitize($c['code']) ?> - <?= sanitize($c['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </form>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($enrolledStudents)): ?>
                        <tr><td colspan="4" class="text-center">Belum ada mahasiswa yang terdaftar di kelas ini.</td></tr>
                    <?php else: ?>
                        <?php foreach ($enrolledStudents as $s): ?>
                            <tr>
                                <td><?= sanitize($s['nim']) ?></td>
                                <td><?= sanitize($s['name']) ?></td>
                                <td><?= sanitize($s['email']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline text-danger" title="Keluarkan dari kelas">
                                        <i class="fas fa-user-minus"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalTambahSiswa" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9999; align-items:center; justify-content:center;">
    <div class="modal-box" style="background:white; padding:25px; border-radius:12px; width:90%; max-width:450px;">
        <div class="modal-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="margin:0;">Tambah Mahasiswa</h3>
            <button onclick="document.getElementById('modalTambahSiswa').style.display='none'" style="border:none; background:none; font-size:24px; cursor:pointer;">&times;</button>
        </div>
        <form action="process.php?action=add_student_to_course" method="POST">
            <input type="hidden" name="course_id" value="<?= $selectedCourse ?>">
            
            <div class="form-group-dash">
                <label class="form-label">Cari Mahasiswa (NIM/Nama):</label>
                <select name="student_id" class="form-select" required>
                    <option value="">-- Pilih Mahasiswa --</option>
                    <?php 
                    // Ambil daftar semua mahasiswa aktif
                    $allStudents = $db->query("SELECT id, name, nim FROM users WHERE role='mahasiswa' AND is_active=1 ORDER BY name ASC");
                    while($row = $allStudents->fetch_assoc()) {
                        echo "<option value='{$row['id']}'>{$row['nim']} - {$row['name']}</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="modal-footer" style="margin-top:25px; text-align:right;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('modalTambahSiswa').style.display='none'">Batal</button>
                <button type="submit" class="btn btn-primary">Daftarkan ke Kelas</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>