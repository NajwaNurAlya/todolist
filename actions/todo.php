<?php
require_once __DIR__ . '/../includes/config.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../dashboard.php');
}

$action  = $_POST['action']  ?? '';
$user_id = (int) $_SESSION['user_id'];

switch ($action) {

    case 'add':
        $task = trim($_POST['task'] ?? '');
        if ($task !== '' && strlen($task) <= 255) {
            $stmt = db()->prepare(
                'INSERT INTO todos (user_id, task) VALUES (?, ?)'
            );
            $stmt->execute([$user_id, $task]);
        }
        break;

    case 'toggle':
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE todos SET status = 1 - status
                 WHERE id = ? AND user_id = ?'
            );
            $stmt->execute([$id, $user_id]);
        }
        break;

    case 'delete':
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = db()->prepare(
                'DELETE FROM todos WHERE id = ? AND user_id = ?'
            );
            $stmt->execute([$id, $user_id]);
        }
        break;
}

redirect('../dashboard.php');
