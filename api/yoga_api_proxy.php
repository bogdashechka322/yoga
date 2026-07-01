<?php
// api/yoga_api_proxy.php — прокси для Yoga API

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

const YOGA_API_BASE = 'https://yoga-api-nzy4.onrender.com/v1';

$action = $_GET['action'] ?? 'categories';
$id = $_GET['id'] ?? null;
$name = $_GET['name'] ?? null;
$level = $_GET['level'] ?? null;

// Формируем URL запроса
$url = YOGA_API_BASE . '/' . $action;

$params = [];
if ($id) $params[] = 'id=' . urlencode($id);
if ($name) $params[] = 'name=' . urlencode($name);
if ($level) $params[] = 'level=' . urlencode($level);

if (!empty($params)) {
    $url .= '?' . implode('&', $params);
}

// Выполняем запрос
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    http_response_code($httpCode);
    echo json_encode(['error' => 'Ошибка получения данных из Yoga API', 'code' => $httpCode]);
    exit;
}

echo $response;
?>