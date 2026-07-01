<?php

require_once 'db.php';

header('Content-Type: application/json');

try {
    $stmt = $pdo->query("
        SELECT 
            r.reviews_id,
            c.first_name AS name,
            r.rating,
            r.comment,
            r.created_date,
            d.name AS direction
        FROM reviews r
        LEFT JOIN clients c ON r.client_id = c.`clients_id`
        LEFT JOIN classes cl ON r.classes_id = cl.classes_id
        LEFT JOIN directions d ON cl.direction_id = d.directions_id
        WHERE r.is_moderated = 1
        ORDER BY r.created_date DESC
        LIMIT 20
    ");
    $reviews = $stmt->fetchAll();

    echo json_encode([
        'success' => true,
        'reviews' => $reviews
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
}
?>