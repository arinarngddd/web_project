<?php
session_start();
require_once 'jwt.php';

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $error = 'Введите логин и пароль.';
    } else {
        if ($login === 'admin' && password_verify($password, password_hash('admin123', PASSWORD_DEFAULT))) {
            $token = jwt_create(['login' => 'admin', 'role' => 'admin']);
            jwt_set_cookie($token);
            header('Location: admin.php');
            exit();
        }

        $users_file = 'users.txt';
        if (file_exists($users_file)) {
            $lines = file($users_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $parts = explode(':', $line);
                if (count($parts) >= 2 && $parts[0] === $login) {
                    if (password_verify($password, $parts[1])) {
                        $token = jwt_create(['login' => $login, 'role' => 'user']);
                        jwt_set_cookie($token);
                        header('Location: /webProject/');
                        exit();
                    }
                }
            }
        }

        $error = 'Неверный логин или пароль.';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход | Drupal-Coder</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .box { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h1 { color: #050c33; margin-bottom: 24px; text-align: center; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; color: #333; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #050c33; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #0d153d; }
        .error { background: #f8d7da; color: #721c24; padding: 12px; border-radius: 4px; margin-bottom: 16px; }
        .info { background: #d1ecf1; color: #0c5460; padding: 12px; border-radius: 4px; margin-bottom: 16px; font-size: 14px; }
        .back { text-align: center; margin-top: 16px; }
        .back a { color: #050c33; margin: 0 8px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Вход</h1>
        <div class="info">Сессия активна 15 минут</div>
        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post" action="login.php">
            <div class="form-group">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Войти</button>
        </form>
        <div class="back">
            <a href="register.php">Регистрация</a> | <a href="/webProject/">На главную</a>
        </div>
    </div>
</body>
</html>