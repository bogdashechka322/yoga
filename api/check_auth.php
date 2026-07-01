<?php


require_once 'db.php';

header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT ` clients_id`, first_name, last_name, email, phone, role FROM clients WHERE ` clients_id` = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if ($user) {
        echo json_encode([
            'authenticated' => true,
            'user' => [
                'id' => $user[' clients_id'],
                'name' => $user['first_name'] . ' ' . $user['last_name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'role' => $user['role']
            ]
        ]);
        exit;
    }
}

echo json_encode(['authenticated' => false]);
?>