<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$db = getDB();
$students = $db->query("SELECT * FROM users WHERE role='mahasiswa' ORDER BY name ASC");

$pageTitle = 'Manajemen Mahasiswa';
$activePage = 'students';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Mahasiswa</div>
        <button class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Tambah Mahasiswa</button>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($s = $students->fetch_assoc()): ?>
                <tr>
                    <td><?= $s['nim'] ?></td>
                    <td><?= sanitize($s['name']) ?></td>
                    <td><?= $s['email'] ?></td>
                    <td><span class="badge badge-success">Aktif</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline"><i class="fas fa-edit"></i></button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Tambah <?= ucfirst($activePage) ?></div>
            <button class="modal-close" onclick="toggleModal()">×</button>
        </div>
        <form action="process.php?action=add_user" method="POST" class="modal-body">
            <input type="hidden" name="role" value="<?= ($activePage === 'students') ? 'mahasiswa' : 'dosen' ?>">
            <div class="form-group-dash">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-input" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label"><?= ($activePage === 'students') ? 'NIM' : 'NIP' ?></label>
                <input type="text" name="id_num" class="form-input" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-input" required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Password Default</label>
                <input type="password" name="password" class="form-input" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
function toggleModal() {
    document.getElementById('addModal').classList.toggle('active');
}
// Update tombol tambah di card-header agar memanggil toggleModal()
document.querySelector('.btn-primary').setAttribute('onclick', 'toggleModal()');
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>