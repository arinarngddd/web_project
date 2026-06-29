<?php
session_start();

// Подключаем БД напрямую
$db_host = 'localhost';
$db_user = 'u82362';
$db_pass = '8237381';   
$db_name = 'u82362';
try {
    $db = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC)
    );
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['type' => 'error', 'message' => '❌ Ошибка подключения к базе данных']);
    exit();
}

// === ОБРАБОТКА POST ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ip = $_SERVER['REMOTE_ADDR'];
    $name = isset($_POST['name']) ? trim(strip_tags($_POST['name'])) : '';
    $phone = isset($_POST['phone']) ? trim(strip_tags($_POST['phone'])) : '';
    $email = isset($_POST['email']) ? trim(strip_tags($_POST['email'])) : '';
    $comment = isset($_POST['comment']) ? trim(strip_tags($_POST['comment'])) : '';

    $errors = array();
    if (empty($name) || strlen($name) < 2) $errors[] = 'Введите корректное имя';
    if (empty($phone) || strlen(preg_replace('/[^0-9+]/', '', $phone)) < 10) $errors[] = 'Введите корректный телефон';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Введите корректный email';
    if (empty($comment) || strlen($comment) < 10) $errors[] = 'Сообщение слишком короткое';

    header('Content-Type: application/json');

    if (!empty($errors)) {
        echo json_encode([
            'type' => 'error',
            'message' => '❌ ' . implode(', ', $errors)
        ]);
        exit();
    }

    try {
        $stmt = $db->prepare("INSERT INTO contacts (name, phone, email, comment, ip, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $phone, $email, $comment, $ip, date('Y-m-d H:i:s')]);

        echo json_encode([
            'type' => 'success',
            'message' => '✅ Спасибо! Ваша заявка принята. Мы свяжемся с вами в ближайшее время.'
        ]);
    } catch (Exception $e) {
        echo json_encode([
            'type' => 'error',
            'message' => '❌ Ошибка сохранения: ' . $e->getMessage()
        ]);
    }
    exit();
}

// Если не POST — редирект на главную
header('Location: /');
exit();
