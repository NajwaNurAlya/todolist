<?php
require_once __DIR__ . '/includes/config.php';
requireGuest();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = 'Username dan password tidak boleh kosong.';
    } else {
        $stmt = db()->prepare('SELECT id, password FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['username'] = $username;
            redirect('dashboard.php');
        } else {
            $error = 'Username atau password tidak sesuai.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — To Do List</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>



<div class="auth-wrapper">
  <div class="auth-card" id="authCard">

    <div class="brand-logo">
      <div class="icon-wrap"><i class="bi bi-check2-all"></i></div>
      <span class="brand-name">To Do List</span>
    </div>

    <div class="auth-heading">
      <h1>Selamat Datang!</h1>
      <p>Masuk ke akun kamu dan mulai produktif</p>
    </div>

    <?php if ($error): ?>
      <div class="alert-custom alert-error" id="errAlert">
        <i class="bi bi-exclamation-circle-fill"></i>
        <?= e($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="login.php" id="loginForm">

      <div class="input-group">
        <label class="form-label" for="username">Username</label>
        <i class="bi bi-person icon-prefix" style="top:calc(50% + 12px)"></i>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control"
          placeholder="Masukkan username"
          value="<?= e($_POST['username'] ?? '') ?>"
          required
          autocomplete="username"
        >
      </div>

      <div class="input-group">
        <label class="form-label" for="password">Password</label>
        <i class="bi bi-lock icon-prefix" style="top:calc(50% + 12px)"></i>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="Masukkan password"
          required
          autocomplete="current-password"
          style="padding-right:2.8rem"
        >
        <button type="button" id="togglePw"
          style="position:absolute;right:.85rem;top:calc(50% + 12px);transform:translateY(-50%);
                 background:none;border:none;cursor:pointer;color:var(--text-faint);font-size:1.05rem;
                 transition:color var(--t-fast);padding:0;"
          aria-label="Toggle password">
          <i class="bi bi-eye" id="eyeIcon"></i>
        </button>
      </div>

      <button type="submit" class="btn-primary-custom" style="margin-top:.6rem">
        <i class="bi bi-box-arrow-in-right"></i>
        Masuk
      </button>
    </form>

    <div class="divider">atau</div>

    <div class="auth-footer">
      Belum punya akun?
      <a href="register.php">Daftar sekarang</a>
    </div>


  </div>
</div>

<script src="js/app.js"></script>
<script>
  const togglePw = document.getElementById('togglePw');
  const pwInput  = document.getElementById('password');
  const eyeIcon  = document.getElementById('eyeIcon');
  if (togglePw) {
    togglePw.addEventListener('click', () => {
      const isText = pwInput.type === 'text';
      pwInput.type = isText ? 'password' : 'text';
      eyeIcon.className = isText ? 'bi bi-eye' : 'bi bi-eye-slash';
      togglePw.style.color = isText ? 'var(--text-faint)' : 'var(--lavender-deep)';
    });
  }


</script>
</body>
</html>