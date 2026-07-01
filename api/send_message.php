<?php
// api/send_message.php — упрощённая версия
require_once 'db.php';

header('Content-Type: application/json');

// ===== ОТЛАДКА: записываем всё в лог =====
error_log('=== ОТПРАВКА СООБЩЕНИЯ ===');
error_log(print_r($_POST, true));

// Получение данных
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Заполните обязательные поля']);
    exit;
}

try {
    // Проверяем, существует ли таблица
    $pdo->query("SELECT 1 FROM messages LIMIT 1");

    $client_id = isset($_SESSION['user_id']) ? $_SESSION['user_idы'] : null;

    $sql = "INSERT INTO messages (client_id, name, email, phone, subject, message) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$client_id, $name, $email, $phone, $subject, $message]);

    echo json_encode([
        'success' => true,
        'message' => 'Сообщение отправлено!'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка БД: ' . $e->getMessage()
    ]);
}
?>