<?php
require_once 'db.php';

header('Content-Type: application/json');

$first_name = trim($_POST['first_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

if (empty($first_name) || empty($email) || empty($phone) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Некорректный email']);
    exit;
}

if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Пароль должен быть не менее 8 символов']);
    exit;
}

if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'Пароли не совпадают']);
    exit;
}

try {

    $stmt = $pdo->prepare("SELECT ` clients_id` FROM clients WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Пользователь с таким email уже существует']);
        exit;
    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO clients (first_name, last_name, email, phone, password_hash, role, registration_date) 
            VALUES (?, ?, ?, ?, ?, 'user', NOW())";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$first_name, '', $email, $phone, $password_hash]);

    echo json_encode([
        'success' => true,
        'message' => 'Регистрация успешна! Теперь вы можете войти.'
    ]);

} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка сервера: ' . $e->getMessage()
    ]);
}
?>