<?php
session_start();
require_once 'jwt.php';

$jwt_payload = jwt_from_cookie();
if (!$jwt_payload || ($jwt_payload['role'] ?? '') !== 'admin') {
    header('Location: login.php');
    exit();
}

$db_host = 'localhost';
$db_user = 'u82362';
$db_pass = '8237381';   
$db_name = 'u82362';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД.");
}

$message = '';
$edit_mode = false;
$edit_contact = null;

if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM contacts WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_contact = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_contact) { $edit_mode = true; }
}

if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim(strip_tags($_POST['name'] ?? ''));
    $phone = trim(strip_tags($_POST['phone'] ?? ''));
    $email = trim(strip_tags($_POST['email'] ?? ''));
    $comment = trim(strip_tags($_POST['comment'] ?? ''));
    if ($id > 0 && !empty($name) && !empty($email)) {
        try {
            $stmt = $pdo->prepare("UPDATE contacts SET name = ?, phone = ?, email = ?, comment = ? WHERE id = ?");
            $stmt->execute([$name, $phone, $email, $comment, $id]);
            $message = 'Заявка #' . $id . ' обновлена.';
        } catch (Exception $e) {
            $message = 'Ошибка обновления: ' . $e->getMessage();
        }
    }
    header('Location: admin.php' . ($message ? '?msg=' . urlencode($message) : ''));
    exit();
}

if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("DELETE FROM contacts WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Заявка #' . $id . ' удалена.';
    }
    header('Location: admin.php' . ($message ? '?msg=' . urlencode($message) : ''));
    exit();
}

if (isset($_GET['msg'])) { $message = $_GET['msg']; }

$stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 100");
$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель | Заявки</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .header { background: #050c33; color: white; padding: 20px; margin: -20px -20px 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; }
        .header a { color: #32CD32; text-decoration: none; }
        .message { padding: 12px; border-radius: 4px; margin-bottom: 20px; }
        .message.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #050c33; color: white; }
        tr:hover { background: #f9f9f9; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-edit { background: #ffc107; color: #212529; }
        .btn-delete { background: #F14D34; color: white; }
        .btn-save { background: #32CD32; color: white; }
        .btn-cancel { background: #6c757d; color: white; }
        .edit-form { background: #f8f9fa; padding: 20px; border-radius: 4px; margin-bottom: 20px; }
        .edit-form input, .edit-form textarea { width: 100%; padding: 8px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 4px; }
        .empty { text-align: center; padding: 40px; color: #666; }
        .count { margin-bottom: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Админ-панель — Заявки</h1>
        <span><?= sanitize($jwt_payload['login']) ?> | <a href="logout.php">Выйти</a></span>
    </div>
    <?php if ($message): ?>
        <div class="message success"><?= sanitize($message) ?></div>
    <?php endif; ?>
    <div class="count">Всего заявок: <?= count($contacts) ?></div>
    <?php if ($edit_mode && $edit_contact): ?>
    <div class="edit-form">
        <h3>Редактирование заявки #<?= $edit_contact['id'] ?></h3>
        <form method="post" action="admin.php">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $edit_contact['id'] ?>">
            <label>Имя:</label>
            <input type="text" name="name" value="<?= sanitize($edit_contact['name']) ?>" required>
            <label>Телефон:</label>
            <input type="text" name="phone" value="<?= sanitize($edit_contact['phone']) ?>">
            <label>Email:</label>
            <input type="email" name="email" value="<?= sanitize($edit_contact['email']) ?>" required>
            <label>Сообщение:</label>
            <textarea name="comment" rows="4"><?= sanitize($edit_contact['comment']) ?></textarea>
            <button type="submit" class="btn btn-save">Сохранить</button>
            <a href="admin.php" class="btn btn-cancel">Отмена</a>
        </form>
    </div>
    <?php endif; ?>
    <?php if (!empty($contacts)): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Email</th><th>Сообщение</th><th>IP</th><th>Дата</th><th>Действия</th></tr>
        </thead>
        <tbody>
            <?php foreach ($contacts as $c): ?>
            <tr>
                <td><?= sanitize($c['id']) ?></td>
                <td><?= sanitize($c['name']) ?></td>
                <td><?= sanitize($c['phone']) ?></td>
                <td><?= sanitize($c['email']) ?></td>
                <td><?= nl2br(sanitize(substr($c['comment'], 0, 100))) ?><?= strlen($c['comment']) > 100 ? '...' : '' ?></td>
                <td><?= sanitize($c['ip']) ?></td>
                <td><?= sanitize($c['created_at']) ?></td>
                <td>
                    <a href="admin.php?edit=<?= $c['id'] ?>" class="btn btn-edit">✏️</a>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Удалить заявку #<?= $c['id'] ?>?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                        <button type="submit" class="btn btn-delete">🗑</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
    <div class="empty"><h2>Заявок пока нет</h2></div>
    <?php endif; ?>
    <p style="margin-top: 20px;"><a href="/">← На главную</a></p>
</body>
</html>