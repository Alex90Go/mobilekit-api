<?php
/**
 * mobilekit-api — front controller.
 * All app traffic lands here: /api/v1/...
 */
define('API_ROOT', dirname(__DIR__));

require API_ROOT . '/lib/Database.php';
require API_ROOT . '/lib/Devices.php';
require API_ROOT . '/lib/Sync.php';

header('Content-Type: application/json; charset=utf-8');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = preg_replace('#^/api/v1#', '', $uri);
$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'POST' && $uri === '/devices') {
        echo json_encode(Devices::register(
            json_decode(file_get_contents('php://input'), true)));
    } elseif ($method === 'GET' && $uri === '/sync') {
        $since = isset($_GET['since']) ? (int)$_GET['since'] : 0;
        echo json_encode(Sync::pull($since));
    } elseif ($method === 'POST' && $uri === '/push-tokens') {
        $b = json_decode(file_get_contents('php://input'), true);
        echo json_encode(Devices::savePushToken(
            $b['device_id'], $b['token']));
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'not found'));
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array('error' => $e->getMessage()));
}
