<?php
// api/get_pricing.php — получение тарифов и оборудования

require_once 'db.php';

header('Content-Type: application/json');

try {
    // ===== ТАРИФЫ (абонементы) =====
    $stmt = $pdo->query("
        SELECT 
            subscriptions_id,
            name,
            price,
            visits_count,
            validity_days,
            description
        FROM subscriptions
        ORDER BY price ASC
    ");
    $subscriptions = $stmt->fetchAll();

    // ===== ОБОРУДОВАНИЕ =====
    $stmt = $pdo->query("
        SELECT 
            equipment_id,
            name,
            category,
            total_quantity,
            available_quantity,
            image_url
        FROM equipment
        WHERE available_quantity > 0
        ORDER BY category, name
    ");
    $equipment = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'subscriptions' => $subscriptions,
        'equipment' => $equipment
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
}
?>