<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$db = getDB();
$lecturers = $db->query("SELECT * FROM users WHERE role='dosen' ORDER BY name ASC");

$pageTitle = 'Manajemen Dosen';
$activePage = 'lecturers';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Dosen</div>
        <button class="btn btn-sm btn-primary" onclick="toggleModal()"><i class="fas fa-plus"></i> Tambah Dosen</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($lecturers->num_rows > 0): ?>
                    <?php while($l = $lecturers->fetch_assoc()): ?>
                    <tr>
                        <td><?= $l['nip'] ?></td>
                        <td><?= sanitize($l['name']) ?></td>
                        <td><?= $l['email'] ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline"><i class="fas fa-edit"></i> Edit</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Belum ada data dosen.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Tambah Dosen Baru</div>
            <button class="modal-close" onclick="toggleModal()">×</button>
        </div>
        <form action="process.php?action=add_user" method="POST" class="modal-body">
            <input type="hidden" name="role" value="dosen">
            
            <div class="form-group-dash">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" placeholder="Contoh: Dr. Ahmad" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">NIP (Nomor Induk Pegawai)</label>
                <input type="text" name="id_num" class="form-input" placeholder="Contoh: 1985xxxx" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" placeholder="email@clazzy.id" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Masukkan password default" required>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="toggleModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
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