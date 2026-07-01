<?php
// api/buy_subscription.php — покупка абонемента

require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Для покупки необходимо авторизоваться']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$subscription_id = $data['subscription_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$subscription_id) {
    echo json_encode(['success' => false, 'message' => 'ID тарифа не указан']);
    exit;
}

try {
    // Проверяем, существует ли такой тариф
    $stmt = $pdo->prepare("SELECT visits_count, validity_days, price FROM subscriptions WHERE subscriptions_id = ?");
    $stmt->execute([$subscription_id]);
    $subscription = $stmt->fetch();

    if (!$subscription) {
        echo json_encode(['success' => false, 'message' => 'Тариф не найден']);
        exit;
    }

    // Деактивируем старые абонементы
    $stmt = $pdo->prepare("UPDATE client_subscriptions SET is_active = 0 WHERE client_id = ?");
    $stmt->execute([$user_id]);

    // Создаём новый абонемент
    $visits_left = $subscription['visits_count'] > 0 ? $subscription['visits_count'] : 999;
    $end_date = date('Y-m-d H:i:s', strtotime('+' . $subscription['validity_days'] . ' days'));

    $stmt = $pdo->prepare("
        INSERT INTO client_subscriptions (client_id, subscription_id, end_date, visits_left, is_active) 
        VALUES (?, ?, ?, ?, 1)
    ");
    $stmt->execute([$user_id, $subscription_id, $end_date, $visits_left]);

    echo json_encode([
        'success' => true,
        'message' => 'Абонемент успешно приобретён!'
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
}
?>