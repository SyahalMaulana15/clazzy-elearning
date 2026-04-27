<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$db = getDB();
$courses = $db->query("SELECT c.*, u.name as lecturer_name FROM courses c LEFT JOIN users u ON c.lecturer_id = u.id");

$pageTitle = 'Mata Kuliah';
$activePage = 'courses';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Kelola Mata Kuliah</div>
        <button class="btn btn-sm btn-primary" onclick="toggleModal()">Tambah MK</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Mata Kuliah</th>
                    <th>Dosen Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($courses->num_rows > 0): ?>
                    <?php while($c = $courses->fetch_assoc()): ?>
                    <tr>
                        <td><?= $c['code'] ?></td>
                        <td><?= sanitize($c['name']) ?></td>
                        <td><?= sanitize($c['lecturer_name'] ?? 'Belum ada dosen') ?></td>
                        <td><button class="btn btn-sm btn-outline">Detail</button></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">Belum ada mata kuliah.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Tambah Mata Kuliah Baru</div>
            <button class="modal-close" onclick="toggleModal()">×</button>
        </div>
        <form action="process.php?action=add_course" method="POST" class="modal-body">
            <div class="form-group-dash">
                <label class="form-label">Kode Mata Kuliah</label>
                <input type="text" name="code" class="form-input" placeholder="Contoh: MK001" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Nama Mata Kuliah</label>
                <input type="text" name="name" class="form-input" placeholder="Contoh: Algoritma" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Dosen Pengampu</label>
                <select name="lecturer_id" class="form-select" required>
                    <option value="">-- Pilih Dosen --</option>
                    <?php 
                    $ldb = getDB()->query("SELECT id, name FROM users WHERE role='dosen' AND is_active=1");
                    while($l = $ldb->fetch_assoc()) echo "<option value='{$l['id']}'>{$l['name']}</option>";
                    ?>
                </select>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="toggleModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleModal() {
    const modal = document.getElementById('addModal');
    modal.classList.toggle('active');
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>