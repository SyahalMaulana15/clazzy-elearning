<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('admin');

$db = getDB();
$announcements = $db->query("SELECT * FROM announcements ORDER BY created_at DESC");

$pageTitle = 'Pengumuman';
$activePage = 'announcements';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <div class="card-title">Broadcast Pengumuman</div>
        <button class="btn btn-sm btn-primary" onclick="toggleModal()"><i class="fas fa-bullhorn"></i> Buat Baru</button>
    </div>
    <div class="card-body">
        <?php if ($announcements->num_rows > 0): ?>
            <?php while($a = $announcements->fetch_assoc()): ?>
            <div class="announce-card" style="border-left: 4px solid var(--primary); padding-left: 15px; margin-bottom: 20px;">
                <div class="fw-700" style="font-size: 16px; color: var(--gray-900);"><?= sanitize($a['title']) ?></div>
                <p style="margin: 5px 0; color: var(--gray-700);"><?= nl2br(sanitize($a['content'])) ?></p>
                <small class="text-muted"><i class="far fa-clock"></i> <?= timeAgo($a['created_at']) ?></small>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-bullhorn" style="font-size: 40px; opacity: 0.2;"></i>
                <p>Belum ada pengumuman yang dipublikasikan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<div id="addModal" class="modal-overlay">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-title">Buat Pengumuman Baru</div>
            <button class="modal-close" onclick="toggleModal()">×</button>
        </div>
        <form action="process.php?action=add_announcement" method="POST" class="modal-body">
            <div class="form-group-dash">
                <label class="form-label">Judul Pengumuman</label>
                <input type="text" name="title" class="form-input" placeholder="Masukkan judul yang menarik..." required>
            </div>
            <div class="form-group-dash">
                <label class="form-label">Isi Konten</label>
                <textarea name="content" class="form-textarea" placeholder="Tuliskan detail informasi di sini..." rows="5" required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="toggleModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Publish Sekarang</button>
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