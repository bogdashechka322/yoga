<?php
// api/add_review.php — добавление отзыва

require_once 'db.php';

header('Content-Type: application/json');

$name = trim($_POST['name'] ?? '');
$direction_name = trim($_POST['direction'] ?? '');
$rating = (int)($_POST['rating'] ?? 0);
$comment = trim($_POST['comment'] ?? '');

if (empty($name) || empty($direction_name) || $rating < 1 || $rating > 5 || empty($comment)) {
    echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT directions_id FROM directions WHERE name = ?");
    $stmt->execute([$direction_name]);
    $direction = $stmt->fetch();
    $direction_id = $direction ? $direction['directions_id'] : null;

    $class_id = null;
    if ($direction_id) {
        $stmt = $pdo->prepare("SELECT classes_id FROM classes WHERE direction_id = ? LIMIT 1");
        $stmt->execute([$direction_id]);
        $class = $stmt->fetch();
        $class_id = $class ? $class['classes_id'] : null;
    }

    $client_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

    if (!$client_id) {
        $stmt = $pdo->prepare("SELECT ` clients_id` FROM clients WHERE email = 'guest@yogastudio.ru'");
        $stmt->execute();
        $guest = $stmt->fetch();
        if ($guest) {
            $client_id = $guest[' clients_id'];
        } else {
            $stmt = $pdo->prepare("INSERT INTO clients (first_name, last_name, email, phone, password_hash, role) VALUES ('Гость', '', 'guest@yogastudio.ru', '', '', 'user')");
            $stmt->execute();
            $client_id = $pdo->lastInsertId();
        }
    }

    $sql = "INSERT INTO reviews (client_id, instructor_id, classes_id, rating, comment, created_date, is_moderated) 
            VALUES (?, ?, ?, ?, ?, NOW(), 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$client_id, 1, $class_id, $rating, $comment]);

    echo json_encode([
        'success' => true,
        'message' => 'Спасибо за ваш отзыв!'
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
}
?>