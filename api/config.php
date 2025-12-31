<?php
// Cấu hình chung cho API
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Xử lý preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Cấu hình database (cho tương lai)
define('DB_HOST', 'localhost');
define('DB_NAME', 'vr_real_estate');
define('DB_USER', 'root');
define('DB_PASS', '');

// Đường dẫn files
define('DATA_PATH', '../assets/data/');
define('IMAGES_PATH', '../assets/images/');

// Hàm tiện ích
function sendJsonResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit();
}

function sendErrorResponse($message, $status = 400) {
    sendJsonResponse([
        'error' => true,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ], $status);
}

// Kiểm tra file tồn tại
function checkFileExists($filePath) {
    if (!file_exists($filePath)) {
        sendErrorResponse("File không tồn tại: " . basename($filePath), 404);
    }
}

// Log function (cho debug)
function logMessage($message) {
    if (defined('DEBUG') && DEBUG) {
        error_log("[VR-API] " . $message);
    }
}

// Enable debug mode trên localhost
if (in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1', 'localhost:8000'])) {
    define('DEBUG', true);
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    define('DEBUG', false);
}

logMessage("API Config loaded");
?>