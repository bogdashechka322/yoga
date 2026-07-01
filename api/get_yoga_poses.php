<?php
// api/get_yoga_poses.php — получение поз из своей БД

require_once 'db.php';

header('Content-Type: application/json');

$level = $_GET['level'] ?? '';
$limit = (int)($_GET['limit'] ?? 6);

try {
    $sql = "SELECT * FROM yoga_poses";
    $params = [];

    if (!empty($level)) {
        $sql .= " WHERE difficulty_level = ?";
        $params[] = $level;
    }

    $sql .= " ORDER BY RAND() LIMIT ?";
    $params[] = $limit;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $poses = $stmt->fetchAll();

    echo json_encode(['success' => true, 'poses' => $poses]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
}
?>