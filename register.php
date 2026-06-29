<?php
session_start();
require_once 'jwt.php';

// Если уже авторизован — редирект
$existing = jwt_from_cookie();
if ($existing) {
    header('Location: /webProject/');
    exit();
}

$credentials = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Генерируем случайные логин и пароль
    $login = 'user_' . bin2hex(random_bytes(4)); // user_a3f7b2c1
    $password = bin2hex(random_bytes(4));        // 8 случайных символов

    // Сохраняем в файл
    $hash = password_hash($password, PASSWORD_DEFAULT);
    file_put_contents('users.txt', "$login:$hash
", FILE_APPEND | LOCK_EX);

    // Создаём JWT на 15 минут
    $token = jwt_create(['login' => $login, 'role' => 'user']);
    jwt_set_cookie($token);

    // Показываем учётные данные (только один раз!)
    $credentials = [
        'login' => $login,
        'password' => $password
    ];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Временная регистрация | Drupal-Coder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 450px; text-align: center; }
        h1 { color: #050c33; margin-bottom: 24px; }
        .btn { width: 100%; padding: 14px; background: #32CD32; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 18px; font-weight: bold; }
        .btn:hover { background: #2eb82e; }
        .credentials { background: #fff8e1; border: 2px solid #ffc107; border-radius: 6px; padding: 20px; margin: 20px 0; text-align: left; }
        .credentials h3 { margin: 0 0 15px; color: #856404; }
        .cred-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; }
        .cred-label { font-weight: bold; color: #555; }
        .cred-value { font-family: monospace; font-size: 1.2em; background: #fff; border: 1px solid #ddd; padding: 5px 10px; border-radius: 4px; }
        .warning { color: #856404; font-size: 0.9em; margin-top: 15px; padding-top: 10px; border-top: 1px dashed #ffc107; }
        .timer { color: #F14D34; font-weight: bold; font-size: 1.1em; margin-top: 10px; }
        .back { margin-top: 20px; }
        .back a { color: #050c33; }
    </style>
</head>
<body>
    <div class="box">
        <h1>⏱ Временная регистрация</h1>

        <?php if ($credentials): ?>
            <div class="credentials">
                <h3>🔑 Ваши временные данные</h3>
                <div class="cred-row">
                    <span class="cred-label">Логин:</span>
                    <span class="cred-value"><?= htmlspecialchars($credentials['login']) ?></span>
                </div>
                <div class="cred-row">
                    <span class="cred-label">Пароль:</span>
                    <span class="cred-value"><?= htmlspecialchars($credentials['password']) ?></span>
                </div>
                <div class="warning">
                    ⚠️ Сохраните эти данные! Они отображаются <strong>только один раз</strong>.
                </div>
                <div class="timer">
                    ⏳ Сессия активна 15 минут
                </div>
            </div>
            <a href="/" class="btn" style="display: inline-block; text-decoration: none; width: auto; padding: 12px 30px;">Перейти на сайт →</a>
        <?php else: ?>
            <p style="color: #666; margin-bottom: 20px;">
                Нажмите кнопку ниже, чтобы получить временный доступ на 15 минут.
            </p>
            <form method="post" action="register.php">
                <button type="submit" class="btn">🚀 Получить временный доступ</button>
            </form>
        <?php endif; ?>

        <div class="back">
            <a href="/">← На главную</a>
        </div>
    </div>
</body>
</html>
