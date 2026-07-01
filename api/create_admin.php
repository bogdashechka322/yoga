<?php
// api/create_admin.php — создание администратора
require_once 'db.php';

$email = 'admin@yogastudio.ru';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Удаляем старого, если есть
$pdo->prepare("DELETE FROM clients WHERE email = ?")->execute([$email]);

// Создаём нового
$stmt = $pdo->prepare("INSERT INTO clients (first_name, last_name, email, phone, password_hash, role) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute(['Admin', 'Admin', $email, '+7-999-999-99-99', $hash, 'admin']);

echo json_encode([
    'success' => true,
    'email' => $email,
    'password' => $password,
    'hash' => $hash
]);
?>