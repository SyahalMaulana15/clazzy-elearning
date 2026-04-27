<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin('mahasiswa');

$db = getDB();
$userId = $_SESSION['user_id'];
$user = getCurrentUser();
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $newPass = $_POST['new_password'] ?? '';
    $avatar = $user['avatar'];

    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        if (in_array(strtolower($ext), ['jpg','jpeg','png','gif','webp'])) {
            $newAvatar = uploadFile($_FILES['avatar'], 'avatars');
            if ($newAvatar) $avatar = $newAvatar;
        }
    }

    if ($newPass) {
        $hashed = password_hash($newPass, PASSWORD_DEFAULT);
        $stmt = $db->prepare("UPDATE users SET name=?, phone=?, address=?, avatar=?, password=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $phone, $address, $avatar, $hashed, $userId);
    } else {
        $stmt = $db->prepare("UPDATE users SET name=?, phone=?, address=?, avatar=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $phone, $address, $avatar, $userId);
    }

    if ($stmt->execute()) {
        $_SESSION['name'] = $name;
        $msg = 'success';
        $user = getCurrentUser();
    }
}

$pageTitle = 'Profil';
$activePage = 'profile';
require_once __DIR__ . '/../includes/header.php';
?>

<?php if ($msg === 'success'): ?>
  <div class="alert alert-success"><i class="fas fa-check-circle"></i> Profil berhasil diperbarui!</div>
<?php endif; ?>

<div class="grid-2">
  <div class="card">
    <div class="card-header"><div class="card-title"><i class="fas fa-user-circle"></i> Informasi Profil</div></div>
    <div class="card-body">
      <div style="text-align:center;margin-bottom:24px;">
        <div class="avatar-large"><?= strtoupper(substr($user['name'],0,1)) ?></div>
        <div style="font-size:20px;font-weight:700;margin-top:12px;"><?= sanitize($user['name']) ?></div>
        <div style="color:var(--gray-500);">Mahasiswa</div>
        <div style="margin-top:8px;"><span class="badge-status info"><?= sanitize($user['nim'] ?? '-') ?></span></div>
      </div>

      <div class="profile-info-grid">
        <div class="profile-info-item">
          <div class="profile-info-label"><i class="fas fa-envelope"></i> Email</div>
          <div class="profile-info-value"><?= sanitize($user['email']) ?></div>
        </div>
        <div class="profile-info-item">
          <div class="profile-info-label"><i class="fas fa-id-card"></i> NIM</div>
          <div class="profile-info-value"><?= sanitize($user['nim'] ?? '-') ?></div>
        </div>
        <div class="profile-info-item">
          <div class="profile-info-label"><i class="fas fa-graduation-cap"></i> Program Studi</div>
          <div class="profile-info-value"><?= sanitize($user['program'] ?? '-') ?></div>
        </div>
        <div class="profile-info-item">
          <div class="profile-info-label"><i class="fas fa-phone"></i> Telepon</div>
          <div class="profile-info-value"><?= sanitize($user['phone'] ?? '-') ?></div>
        </div>
        <div class="profile-info-item">
          <div class="profile-info-label"><i class="fas fa-map-marker-alt"></i> Alamat</div>
          <div class="profile-info-value"><?= sanitize($user['address'] ?? '-') ?></div>
        </div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header"><div class="card-title"><i class="fas fa-edit"></i> Edit Profil</div></div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
        </div>
        <div class="form-group">
          <label>Nomor Telepon</label>
          <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Alamat</label>
          <textarea name="address" class="form-control" rows="2"><?= sanitize($user['address'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
          <label>Foto Profil</label>
          <input type="file" name="avatar" class="form-control" accept="image/*">
        </div>
        <hr style="border-color:var(--gray-200);margin:20px 0;">
        <div class="form-group">
          <label>Password Baru <small class="text-muted">(kosongkan jika tidak ingin mengubah)</small></label>
          <input type="password" name="new_password" class="form-control" placeholder="Password baru...">
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
      </form>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>