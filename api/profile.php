<?php

require_once 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit;
}

$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT ` clients_id`, first_name, last_name, email, phone FROM clients WHERE ` clients_id` = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();


    $stmt = $pdo->prepare("
        SELECT 
            b.bookings_id,
            c.classes_id,
            c.name,
            c.date,
            c.start_time,
            c.end_time,
            d.name AS direction_name,
            CONCAT(i.first_name, ' ', i.last_name) AS instructor_name,
            b.status
        FROM bookings b
        JOIN classes c ON b.class_id = c.classes_id
        JOIN directions d ON c.direction_id = d.directions_id
        JOIN instructors i ON c.instructor_id = i.instructors_id
        WHERE b.client_id = ? 
        ORDER BY c.date, c.start_time
    ");
    $stmt->execute([$user_id]);
    $bookings = $stmt->fetchAll();

    $stmt = $pdo->prepare("
        SELECT 
            s.name, 
            cs.visits_left, 
            cs.end_date, 
            cs.is_active,
            s.price,
            s.visits_count AS total_visits
        FROM client_subscriptions cs
        JOIN subscriptions s ON cs.subscription_id = s.subscriptions_id
        WHERE cs.client_id = ? 
          AND cs.is_active = 1 
          AND cs.end_date > NOW()
        ORDER BY cs.end_date ASC
        LIMIT 1
    ");
    $stmt->execute([$user_id]);
    $subscription = $stmt->fetch();

    if ($subscription && $subscription['visits_left'] <= 0) {
        $pdo->prepare("UPDATE client_subscriptions SET is_active = 0 WHERE client_id = ?")->execute([$user_id]);
        $subscription = null;
    }

    echo json_encode([
        'success' => true,
        'user' => $user,
        'bookings' => $bookings,
        'subscription' => $subscription
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
}
?>