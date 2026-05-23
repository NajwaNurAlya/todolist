<?php
require_once __DIR__ . '/includes/config.php';
requireLogin();

$user_id  = (int) $_SESSION['user_id'];
$username = $_SESSION['username'] ?? 'User';

$stmt = db()->prepare(
    'SELECT id, task, status, created_at
     FROM todos
     WHERE user_id = ?
     ORDER BY created_at DESC'
);
$stmt->execute([$user_id]);
$todos = $stmt->fetchAll();

$total   = count($todos);
$done    = array_sum(array_column($todos, 'status'));
$pending = $total - $done;
$pct     = $total > 0 ? round(($done / $total) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — To Do List</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>



<div class="toast-container" id="toastContainer"></div>

<header class="topbar">
  <div class="topbar-inner">
    <a href="dashboard.php" class="topbar-brand">
      <div class="icon-wrap"><i class="bi bi-check2-all"></i></div>
      <span>To Do List</span>
    </a>

    <div class="topbar-user">
      <span class="greeting">
        Halo, <strong><?= e($username) ?></strong>
      </span>

      <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin logout?')">
        <i class="bi bi-box-arrow-right"></i>
        Logout
      </a>
    </div>
  </div>
</header>

<main class="dashboard-wrapper">

  <?php if ($total > 0): ?>
  <div style="margin-bottom:1.6rem;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem;">
      <span style="font-size:.82rem;font-weight:500;color:var(--text-mid);">
        Progress hari ini
      </span>
      <span style="font-size:.82rem;font-weight:600;color:var(--lavender-deep);">
        <?= $done ?>/<?= $total ?> selesai · <?= $pct ?>%
      </span>
    </div>
    <div style="height:8px;background:rgba(185,163,255,.2);border-radius:4px;overflow:hidden;">
      <div id="progressBar"
           style="height:100%;width:0;background:var(--lavender-deep);border-radius:4px;">
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="stats-row">
    <div class="stat-card">
      <div class="stat-icon purple"><i class="bi bi-clipboard"></i></div>
      <div>
        <div class="stat-label">Total Tugas</div>
        <div class="stat-value"><?= $total ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon pink"><i class="bi bi-check-circle"></i></div>
      <div>
        <div class="stat-label">Selesai</div>
        <div class="stat-value"><?= $done ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon blue"><i class="bi bi-hourglass-split"></i></div>
      <div>
        <div class="stat-label">Pending</div>
        <div class="stat-value"><?= $pending ?></div>
      </div>
    </div>
  </div>

  <div class="add-card">
    <h2><i class="bi bi-pencil-square"></i> Tambah Tugas Baru</h2>
    <form method="POST" action="actions/todo.php" id="addForm">
      <input type="hidden" name="action" value="add">
      <div class="add-task-row">
        <input
          type="text"
          id="taskInput"
          name="task"
          class="form-control"
          placeholder="Add a new task…"
          maxlength="255"
          required
          autocomplete="off"
        >
        <button type="submit" class="btn-add">
          <i class="bi bi-plus-lg"></i>
          Tambah
        </button>
      </div>
    </form>
  </div>

  <div class="tasks-card">
    <div class="tasks-card-header">
      <h2><i class="bi bi-list-task"></i> Daftar Tugasku</h2>
      <div class="filter-tabs">
        <button class="filter-tab active" data-filter="all">Semua</button>
        <button class="filter-tab" data-filter="pending">Pending</button>
        <button class="filter-tab" data-filter="done">Selesai</button>
      </div>
    </div>

    <?php if (empty($todos)): ?>
      <div class="empty-state" id="emptyState">
        <div class="empty-icon"><i class="bi bi-inbox"></i></div>
        <p>Belum ada tugas. Tambahkan tugasmu di atas!</p>
      </div>
    <?php else: ?>
      <ul class="task-list" id="taskList">
        <?php foreach ($todos as $i => $todo): ?>
        <li class="task-item" data-status="<?= $todo['status'] ?>">

          <div class="task-check <?= $todo['status'] ? 'done' : '' ?>"></div>

          <div class="task-text <?= $todo['status'] ? 'done' : '' ?>">
            <?= e($todo['task']) ?>
          </div>

          <div class="task-meta" title="Ditambahkan <?= e($todo['created_at']) ?>">
            <?= date('d M', strtotime($todo['created_at'])) ?>
          </div>

          <?php if ($todo['status']): ?>
            <span class="badge-done">Selesai</span>
          <?php else: ?>
            <span class="badge-pending">Pending</span>
          <?php endif; ?>

          <div class="task-actions">
            <form method="POST" action="actions/todo.php" style="margin:0">
              <input type="hidden" name="action" value="toggle">
              <input type="hidden" name="id" value="<?= $todo['id'] ?>">
              <button
                type="submit"
                class="btn-soft btn-done <?= $todo['status'] ? 'active' : '' ?>"
                title="<?= $todo['status'] ? 'Tandai ulang' : 'Tandai selesai' ?>"
              >
                <i class="bi bi-<?= $todo['status'] ? 'arrow-counterclockwise' : 'check-lg' ?>"></i>
                <span class="d-none d-sm-inline">
                  <?= $todo['status'] ? 'Undo' : 'Done' ?>
                </span>
              </button>
            </form>

            <form method="POST" action="actions/todo.php" style="margin:0"
                  onsubmit="return confirm('Hapus tugas ini?')">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= $todo['id'] ?>">
              <button
                type="submit"
                class="btn-soft btn-delete"
                title="Hapus tugas"
              >
                <i class="bi bi-trash3"></i>
                <span class="d-none d-sm-inline">Hapus</span>
              </button>
            </form>
          </div>

        </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>



</main>

<script src="js/app.js"></script>
<script>
  const bar = document.getElementById('progressBar');
  if (bar) {
    setTimeout(() => { bar.style.width = '<?= $pct ?>%'; }, 200);
  }

  const lastAction = sessionStorage.getItem('lastAction');
  if (lastAction) {
    const toastMap = {
      add:    ['Tugas berhasil ditambahkan!', ''],
      toggle: ['Status tugas diperbarui!',    ''],
      delete: ['Tugas berhasil dihapus.',     ''],
    };
    const [msg, icon] = toastMap[lastAction] || [];
    if (msg) showToast(msg, icon);
    sessionStorage.removeItem('lastAction');
  }

  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', () => {
      const action = form.querySelector('[name="action"]')?.value;
      if (action) sessionStorage.setItem('lastAction', action);
    });
  });
</script>
</body>
</html>
