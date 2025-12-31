<?php
echo "<h2>Kiểm tra các file panorama</h2>\n";

$scenes = [
    'An Khánh LK2' => 'panos/360_AnKhanh_LK2.tiles/preview.jpg',
    'Biệt thự và Liền kề' => 'panos/AK_360_BTvaLK.tiles/preview.jpg',
    'Tổng thể góc cao' => 'panos/AK_360_Tongthengay_goccao_2.tiles/preview.jpg',
    'Tổng thể góc thấp' => 'panos/AK_360_Tongthengay_gocthap_2.tiles/preview.jpg',
    'Tổng thể từ trên cao' => 'panos/AK_360_Tongthengay_Topdown_2.tiles/preview.jpg',
    'Vườn thiền' => 'panos/360_Vuon_thien_V2_6k.tiles/preview.jpg',
    'Khu vực V3' => 'panos/360_V3.tiles/preview.jpg'
];

echo "<table border='1' style='border-collapse: collapse; width: 100%;'>\n";
echo "<tr><th>Scene</th><th>File Path</th><th>Status</th><th>Size</th><th>Preview</th></tr>\n";

foreach ($scenes as $name => $path) {
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td>$path</td>";
    
    if (file_exists($path)) {
        $size = filesize($path);
        $sizeFormatted = number_format($size / 1024, 2) . ' KB';
        echo "<td style='color: green;'>✅ Tồn tại</td>";
        echo "<td>$sizeFormatted</td>";
        echo "<td><img src='$path' style='max-width: 100px; max-height: 60px;' alt='Preview'></td>";
    } else {
        echo "<td style='color: red;'>❌ Không tồn tại</td>";
        echo "<td>-</td>";
        echo "<td>-</td>";
    }
    
    echo "</tr>\n";
}

echo "</table>\n";

// Kiểm tra cấu trúc tiles
echo "<h3>Kiểm tra cấu trúc tiles:</h3>\n";
$sampleTiles = 'panos/360_AnKhanh_LK2.tiles';
if (is_dir($sampleTiles)) {
    echo "<p>✅ Folder tiles tồn tại: $sampleTiles</p>\n";
    
    $faces = ['b', 'd', 'f', 'l', 'r', 'u'];
    foreach ($faces as $face) {
        $facePath = "$sampleTiles/$face";
        if (is_dir($facePath)) {
            echo "<p>✅ Face '$face' tồn tại</p>\n";
            
            // Kiểm tra level
            $levels = glob("$facePath/l*", GLOB_ONLYDIR);
            echo "<p>&nbsp;&nbsp;&nbsp;Levels: " . implode(', ', array_map('basename', $levels)) . "</p>\n";
        } else {
            echo "<p>❌ Face '$face' không tồn tại</p>\n";
        }
    }
} else {
    echo "<p>❌ Folder tiles không tồn tại: $sampleTiles</p>\n";
}

// Test JSON
echo "<h3>Kiểm tra scenes.json:</h3>\n";
$jsonPath = 'assets/data/scenes.json';
if (file_exists($jsonPath)) {
    $jsonContent = file_get_contents($jsonPath);
    $scenes = json_decode($jsonContent, true);
    
    if ($scenes) {
        echo "<p>✅ JSON hợp lệ, có " . count($scenes['scenes']) . " scenes</p>\n";
        foreach ($scenes['scenes'] as $scene) {
            echo "<p>- {$scene['name']} ({$scene['id']})</p>\n";
        }
    } else {
        echo "<p>❌ JSON không hợp lệ: " . json_last_error_msg() . "</p>\n";
    }
} else {
    echo "<p>❌ File scenes.json không tồn tại</p>\n";
}
?>