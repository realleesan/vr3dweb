<?php
require_once 'config.php';

// API endpoint để lấy dữ liệu scenes
try {
    $scenesFile = DATA_PATH . 'scenes.json';
    checkFileExists($scenesFile);
    
    $scenesData = file_get_contents($scenesFile);
    if ($scenesData === false) {
        sendErrorResponse("Không thể đọc file scenes.json", 500);
    }
    
    $scenes = json_decode($scenesData, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        sendErrorResponse("Lỗi parse JSON: " . json_last_error_msg(), 500);
    }
    
    // Validate data structure
    if (!isset($scenes['scenes']) || !is_array($scenes['scenes'])) {
        sendErrorResponse("Cấu trúc dữ liệu scenes không hợp lệ", 500);
    }
    
    // Kiểm tra file panorama có tồn tại không
    foreach ($scenes['scenes'] as &$scene) {
        $panoramaPath = '../' . $scene['panorama'];
        $scene['panorama_exists'] = file_exists($panoramaPath);
        
        // Thêm thông tin metadata
        $scene['last_modified'] = filemtime($scenesFile);
        
        // Validate hotspots
        if (isset($scene['hotspots'])) {
            foreach ($scene['hotspots'] as &$hotspot) {
                // Kiểm tra icon file
                if (isset($hotspot['icon'])) {
                    $iconPath = '../assets/images/icons/' . $hotspot['icon'];
                    $hotspot['icon_exists'] = file_exists($iconPath);
                }
            }
        }
    }
    
    // Thêm metadata
    $response = [
        'success' => true,
        'data' => $scenes,
        'metadata' => [
            'total_scenes' => count($scenes['scenes']),
            'api_version' => '1.0',
            'timestamp' => date('Y-m-d H:i:s'),
            'server_time' => time()
        ]
    ];
    
    logMessage("Scenes data loaded successfully. Total scenes: " . count($scenes['scenes']));
    sendJsonResponse($response);
    
} catch (Exception $e) {
    logMessage("Error loading scenes: " . $e->getMessage());
    sendErrorResponse("Lỗi server: " . $e->getMessage(), 500);
}
?>