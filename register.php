<?php
require_once __DIR__ . '/includes/config.php';
requireGuest();

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = trim($_POST['username']         ?? '');
    $password         = trim($_POST['password']         ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($username === '' || $password === '' || $confirm_password === '') {
        $error = 'Semua field harus diisi.';
    } elseif (strlen($username) < 3 || strlen($username) > 30) {
        $error = 'Username harus 3–30 karakter.';
    } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $error = 'Username hanya boleh mengandung huruf, angka, dan underscore.';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } elseif ($password !== $confirm_password) {
        $error = 'Konfirmasi password tidak cocok.';
    } else {
        $stmt = db()->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah digunakan. Pilih username lain.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            $ins  = db()->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $ins->execute([$username, $hash]);
            $success = 'Akun berhasil dibuat! Silakan login.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — To Do List</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>



<div class="auth-wrapper">
  <div class="auth-card">

    <div class="brand-logo">
      <div class="icon-wrap"><i class="bi bi-check2-all"></i></div>
      <span class="brand-name">To Do List</span>
    </div>

    <div class="auth-heading">
      <h1>Buat Akun Baru</h1>
      <p>Bergabung dan mulai kelola tugasmu</p>
    </div>

    <?php if ($error): ?>
      <div class="alert-custom alert-error">
        <i class="bi bi-exclamation-circle-fill"></i>
        <?= e($error) ?>
      </div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert-custom alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <?= e($success) ?>
        <a href="login.php" style="margin-left:.5rem;color:var(--lavender-deep);font-weight:600;">Login &rarr;</a>
      </div>
    <?php endif; ?>

    <form method="POST" action="register.php" autocomplete="off">

      <div class="input-group">
        <label class="form-label" for="username">Username</label>
        <i class="bi bi-person icon-prefix" style="top:calc(50% + 12px)"></i>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control"
          placeholder="Pilih username unikmu"
          value="<?= e($_POST['username'] ?? '') ?>"
          maxlength="30"
          required
          autocomplete="off"
        >
      </div>

      <div class="input-group">
        <label class="form-label" for="password">Password</label>
        <i class="bi bi-lock icon-prefix" style="top:calc(50% + 6px)"></i>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="Minimal 6 karakter"
          required
          autocomplete="new-password"
        >
        <div class="pw-strength"><div class="pw-strength-bar" id="pwStrengthBar"></div></div>
      </div>

      <div class="input-group">
        <label class="form-label" for="confirm_password">Konfirmasi Password</label>
        <i class="bi bi-shield-lock icon-prefix" style="top:calc(50% + 6px)"></i>
        <input
          type="password"
          id="confirm_password"
          name="confirm_password"
          class="form-control"
          placeholder="Ulangi password"
          required
          autocomplete="new-password"
        >
        <div id="pwMatchMsg" style="font-size:.78rem;margin-top:.3rem;min-height:1rem;font-weight:500;"></div>
      </div>

      <button type="submit" class="btn-primary-custom" style="margin-top:.6rem">
        <i class="bi bi-person-plus-fill"></i>
        Buat Akun
      </button>
    </form>

    <div class="divider">atau</div>

    <div class="auth-footer">
      Sudah punya akun?
      <a href="login.php">Login di sini</a>
    </div>


  </div>
</div>

<script src="js/app.js"></script>
</body>
</html>
