<?php
// api/import_yoga_poses.php — импорт поз из Yoga API в БД

require_once 'db.php';

const YOGA_API_BASE = 'https://yoga-api-nzy4.onrender.com/v1';

function fetchYogaPoses($pdo) {
    $url = YOGA_API_BASE . '/categories';
    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) {
        return ['error' => "Ошибка API: HTTP $httpCode"];
    }

    $data = json_decode($response, true);
    if (!is_array($data)) {
        return ['error' => 'Некорректный ответ API'];
    }

    $count = 0;
    foreach ($data as $category) {
        $categoryId = $category['id'] ?? null;
        $poses = $category['poses'] ?? [];

        foreach ($poses as $pose) {
            $poseId = $pose['id'] ?? 0;
            if (!$poseId) continue;

            // Проверяем, есть ли уже такая поза
            $stmt = $pdo->prepare("SELECT pose_id FROM yoga_poses WHERE pose_id = ?");
            $stmt->execute([$poseId]);
            if ($stmt->fetch()) continue;

            $sql = "INSERT INTO yoga_poses (pose_id, english_name, sanskrit_name, difficulty_level, description, benefits, url_svg, url_png, category_id)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $poseId,
                $pose['english_name'] ?? '',
                $pose['sanskrit_name_adapted'] ?? '',
                $pose['difficulty_level'] ?? 'beginner',
                $pose['pose_description'] ?? '',
                $pose['pose_benefits'] ?? '',
                $pose['url_svg'] ?? '',
                $pose['url_png'] ?? '',
                $categoryId
            ]);
            $count++;
        }
    }
    return ['success' => true, 'imported' => $count];
}

$result = fetchYogaPoses($pdo);
header('Content-Type: application/json');
echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>