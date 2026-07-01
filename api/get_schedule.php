<?php
// api/get_schedule.php — получение расписания из БД

require_once 'db.php';

header('Content-Type: application/json');

$day = $_GET['day'] ?? null;

try {
    $sql = "
        SELECT 
            c.classes_id,
            c.name,
            c.date,
            c.start_time,
            c.end_time,
            c.max_capacity,
            d.name AS direction_name,
            CONCAT(i.first_name, ' ', i.last_name) AS instructor_name,
            (SELECT COUNT(*) FROM bookings b WHERE b.class_id = c.classes_id AND b.status = 'confirmed') AS booked
        FROM classes c
        JOIN directions d ON c.direction_id = d.directions_id
        JOIN instructors i ON c.instructor_id = i.instructors_id
        WHERE c.date >= CURDATE()
    ";

    if ($day) {
        $sql .= " AND DAYNAME(c.date) = ?";
        $params = [$day];
    } else {
        $params = [];
    }

    $sql .= " ORDER BY c.date, c.start_time";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $classes = $stmt->fetchAll();

    // Форматируем данные
    $result = [];
    foreach ($classes as $class) {
        $booked = (int)$class['booked'];
        $max = (int)$class['max_capacity'];
        $spots_left = $max - $booked;

        // Определяем уровень (заглушка, можно добавить в БД)
        $level = 'Все уровни';
        if (strpos($class['name'], 'начинающих') !== false) {
            $level = 'Начинающий';
        } elseif (strpos($class['name'], 'продвинутых') !== false) {
            $level = 'Продвинутый';
        }

        $result[] = [
            'class_id' => $class['classes_id'],
            'day' => date('l', strtotime($class['date'])),
            'name' => $class['name'],
            'direction' => $class['direction_name'],
            'instructor' => $class['instructor_name'],
            'start_time' => substr($class['start_time'], 0, 5),
            'duration' => $class['duration_minutes'] . ' мин',
            'spots_left' => $spots_left,
            'max_capacity' => $max,
            'level' => $level,
            'date' => $class['date']
        ];
    }

    echo json_encode(['success' => true, 'classes' => $result]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
}
?>