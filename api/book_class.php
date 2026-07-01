<?php

require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Для записи необходимо авторизоваться']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$class_id = $data['class_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$class_id) {
    echo json_encode(['success' => false, 'message' => 'ID занятия не указан']);
    exit;
}

try {
   
    $stmt = $pdo->prepare("SELECT classes_id, max_capacity FROM classes WHERE classes_id = ?");
    $stmt->execute([$class_id]);
    $class = $stmt->fetch();

    if (!$class) {
        echo json_encode(['success' => false, 'message' => 'Занятие не найдено']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) as booked FROM bookings WHERE class_id = ? AND status = 'confirmed'");
    $stmt->execute([$class_id]);
    $booked = $stmt->fetch()['booked'];

    $spots_left = $class['max_capacity'] - $booked;

    if ($spots_left <= 0) {
        echo json_encode(['success' => false, 'message' => 'Нет свободных мест']);
        exit;
    }

 
    $stmt = $pdo->prepare("SELECT bookings_id FROM bookings WHERE client_id = ? AND class_id = ? AND status = 'confirmed'");
    $stmt->execute([$user_id, $class_id]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Вы уже записаны на это занятие']);
        exit;
    }

   
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO bookings (client_id, class_id, status) VALUES (?, ?, 'confirmed')");
    $stmt->execute([$user_id, $class_id]);

    $pdo->commit();


$stmt = $pdo->prepare("
    UPDATE client_subscriptions 
    SET visits_left = visits_left - 1, visits_used = visits_used + 1 
    WHERE client_id = ? AND is_active = TRUE AND visits_left > 0
    ORDER BY end_date LIMIT 1
");
$stmt->execute([$user_id]);

   
    $stmt = $pdo->prepare("SELECT COUNT(*) as booked FROM bookings WHERE class_id = ? AND status = 'confirmed'");
    $stmt->execute([$class_id]);
    $booked_new = $stmt->fetch()['booked'];
    $spots_left_new = $class['max_capacity'] - $booked_new;

    echo json_encode([
        'success' => true,
        'message' => 'Вы записаны на занятие!',
        'spots_left' => $spots_left_new,
        'max_capacity' => $class['max_capacity']
    ]);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
}
?>