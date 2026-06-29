<?php
session_start();

// Подключаем БД напрямую
$db_host = 'localhost';
$db_user = 'u82362';
$db_pass = '8237381';   
$db_name = 'u82362';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->query("SELECT * FROM contacts ORDER BY created_at DESC LIMIT 100");
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $db_error = $e->getMessage();
}

function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заявки | Drupal-Coder</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        h1 { color: #050c33; }
        .back { display: inline-block; background: #050c33; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; }
        .admin-link { display: inline-block; background: #32CD32; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; margin-left: 10px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #050c33; color: white; }
        tr:hover { background: #f9f9f9; }
        .empty { text-align: center; padding: 40px; color: #666; }
        .count { margin-bottom: 20px; font-weight: bold; color: #333; }
        .error { color: red; padding: 20px; background: #fee; border-radius: 4px; }
    </style>
</head>
<body>
    <a href="/" class="back">← На главную</a>
    <a href="login.php" class="admin-link">🔐 Вход для админа</a>
    <h1>Заявки с формы</h1>

    <?php if (isset($db_error)): ?>
        <div class="error">Ошибка БД: <?= sanitize($db_error) ?></div>
    <?php else: ?>
        <div class="count">Всего заявок: <?= count($contacts) ?></div>

        <?php if (!empty($contacts)): ?>
        <table>
            <thead>
                <tr><th>ID</th><th>Имя</th><th>Телефон</th><th>Email</th><th>Сообщение</th><th>IP</th><th>Дата</th></tr>
            </thead>
            <tbody>
                <?php foreach ($contacts as $c): ?>
                <tr>
                    <td><?= sanitize($c['id']) ?></td>
                    <td><?= sanitize($c['name']) ?></td>
                    <td><?= sanitize($c['phone']) ?></td>
                    <td><?= sanitize($c['email']) ?></td>
                    <td><?= nl2br(sanitize($c['comment'])) ?></td>
                    <td><?= sanitize($c['ip']) ?></td>
                    <td><?= sanitize($c['created_at']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="empty">
            <h2>Заявок пока нет</h2>
            <p>Отправьте тестовую заявку через <a href="contact.php">форму</a>.</p>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
