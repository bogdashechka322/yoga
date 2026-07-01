<?php
// api/test_hash.php
require_once 'db.php';

header('Content-Type: application/json');

$email = 'admin@yogastudio.ru';
$password = 'admin123';

$stmt = $pdo->prepare("SELECT password_hash FROM clients WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    $verify = password_verify($password, $user['password_hash']);
    echo json_encode([
        'hash' => $user['password_hash'],
        'verify' => $verify
    ]);
} else {
    echo json_encode(['error' => 'Пользователь не найден']);
}
?>