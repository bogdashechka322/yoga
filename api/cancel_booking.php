<?php
// api/cancel_booking.php — отмена записи с возвратом мест

require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$booking_id = $data['booking_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$booking_id) {
    echo json_encode(['success' => false, 'message' => 'ID записи не указан']);
    exit;
}

try {
    // Проверяем, что запись принадлежит пользователю
    $stmt = $pdo->prepare("SELECT class_id FROM bookings WHERE bookings_id = ? AND client_id = ? AND status = 'confirmed'");
    $stmt->execute([$booking_id, $user_id]);
    $booking = $stmt->fetch();

    if (!$booking) {
        echo json_encode(['success' => false, 'message' => 'Запись не найдена']);
        exit;
    }

    // Отменяем запись
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("UPDATE bookings SET status = 'cancelled' WHERE bookings_id = ? AND client_id = ?");
    $stmt->execute([$booking_id, $user_id]);

    $pdo->commit();

    echo json_encode(['success' => true, 'message' => 'Запись отменена']);

} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
}
?>