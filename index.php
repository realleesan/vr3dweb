<?php
// Load cấu hình scenes từ JSON
$scenesData = file_get_contents('assets/data/scenes.json');
$scenesJson = json_decode($scenesData, true);
$scenes = $scenesJson['scenes'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VR Real Estate Demo - With Hotspots</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #000; color: white; overflow: hidden; }
        #container { width: 100%; height: 100vh; position: relative; }
        
        /* Header */
        .header { 
            position: absolute; 
            top: 0; 
            left: 0; 
            right: 0; 
            height: 60px; 
            background: rgba(0,0,0,0.8); 
            backdrop-filter: blur(10px);
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            padding: 0 20px; 
            z-index: 1000; 
        }
        
        .logo { display: flex; align-items: center; gap: 10px; }
        .logo h1 { font-size: 1.2rem; font-weight: 600; }
        .header-controls { display: flex; gap: 10px; }
        
        /* Controls */
        .controls { 
            position: absolute; 
            bottom: 20px; 
            left: 50%; 
            transform: translateX(-50%); 
            background: rgba(0,0,0,0.8); 
            backdrop-filter: blur(10px);
            padding: 15px 25px; 
            border-radius: 25px; 
            z-index: 1000; 
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        select, button { 
            padding: 8px 12px; 
            border: none;
            border-radius: 5px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.3);
            color: white;
            cursor: pointer;
        }
        button:hover, select:hover { background: rgba(255,255,255,0.2); }
        
        .control-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        /* Status */
        .status {
            position: absolute;
            top: 70px;
            left: 20px;
            background: rgba(0,0,0,0.8);
            padding: 10px 15px;
            border-radius: 8px;
            z-index: 1000;
            max-width: 300px;
            font-size: 0.9rem;
        }
        
        /* Coordinate Display */
        .coordinates {
            position: absolute;
            top: 70px;
            right: 20px;
            background: rgba(0,0,0,0.9);
            padding: 15px;
            border-radius: 8px;
            z-index: 1000;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            border: 1px solid rgba(255,255,255,0.2);
            min-width: 200px;
        }
        
        .coordinates h4 {
            margin: 0 0 10px 0;
            color: #4CAF50;
            font-size: 0.9rem;
        }
        
        .coord-line {
            margin: 5px 0;
            display: flex;
            justify-content: space-between;
        }
        
        .coord-label {
            color: #888;
        }
        
        .coord-value {
            color: #fff;
            font-weight: bold;
        }
        
        /* Loading */
        .loading {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 2000;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top: 4px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Info Popup */
        .popup {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 3000;
            opacity: 1;
            transition: opacity 0.3s ease;
        }
        
        .popup.hidden { opacity: 0; pointer-events: none; }
        
        .popup-content {
            background: #fff;
            color: #333;
            max-width: 500px;
            width: 90%;
            padding: 30px;
            border-radius: 10px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        
        .popup-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }
        
        /* Tooltip */
        .tooltip {
            position: absolute;
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            pointer-events: none;
            z-index: 2000;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
            opacity: 0;
            transition: opacity 0.2s ease;
            max-width: 200px;
            text-align: center;
        }
        
        .tooltip.show {
            opacity: 1;
        }
        
        .tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -5px;
            border-width: 5px;
            border-style: solid;
            border-color: rgba(0, 0, 0, 0.9) transparent transparent transparent;
        }
        
        #viewer { width: 100%; height: 100%; cursor: crosshair; }
        .hidden { display: none !important; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <h1>VR Real Estate Demo</h1>
        </div>
        <div class="header-controls">
            <button class="control-btn" onclick="toggleFullscreen()" title="Toàn màn hình">⛶</button>
            <button class="control-btn" onclick="showInfo()" title="Thông tin">ℹ️</button>
        </div>
    </div>
    
    <div class="status" id="status">Đang khởi tạo...</div>
    
    <!-- Coordinate Display -->
    <div class="coordinates" id="coordinates">
        <h4>🎯 Tọa độ 3D</h4>
        <div class="coord-line">
            <span class="coord-label">X:</span>
            <span class="coord-value" id="coord-x">0</span>
        </div>
        <div class="coord-line">
            <span class="coord-label">Y:</span>
            <span class="coord-value" id="coord-y">0</span>
        </div>
        <div class="coord-line">
            <span class="coord-label">Z:</span>
            <span class="coord-value" id="coord-z">0</span>
        </div>
        <div class="coord-line">
            <span class="coord-label">Distance:</span>
            <span class="coord-value" id="coord-dist">0</span>
        </div>
        <div style="margin-top: 10px; font-size: 0.75rem; color: #666;">
            Di chuyển chuột để xem tọa độ<br>
            <span style="color: #4CAF50;">Chuột phải: Copy tọa độ</span>
        </div>
    </div>
    
    <div class="loading" id="loading">
        <div class="spinner"></div>
        <p>Đang tải trải nghiệm 360°...</p>
        <p id="loadingDetail">Khởi tạo viewer...</p>
    </div>
    
    <div id="container">
        <div id="viewer"></div>
        <!-- Tooltip for hotspots -->
        <div id="tooltip" class="tooltip"></div>
    </div>
    
    <div class="controls">
        <div class="scene-selector">
            <label>Chọn không gian:</label>
            <select id="sceneSelect" onchange="switchScene()">
                <?php foreach($scenes as $index => $scene): ?>
                    <option value="<?= $index ?>" <?= $index == 4 ? 'selected' : '' ?>><?= htmlspecialchars($scene['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="zoom-controls">
            <button class="control-btn" onclick="zoomIn()">+</button>
            <button class="control-btn" onclick="zoomOut()">-</button>
        </div>
        
        <button onclick="resetView()">Reset</button>
    </div>
    
    <!-- Info Popup -->
    <div id="info-popup" class="popup hidden">
        <div class="popup-content">
            <button class="popup-close" onclick="hideInfo()">&times;</button>
            <h3 id="popup-title">VR Real Estate Demo</h3>
            <div id="popup-description">
                <p><strong>Điều khiển:</strong></p>
                <ul>
                    <li>🖱️ <strong>Kéo chuột:</strong> Xoay 360°</li>
                    <li>🔍 <strong>Scroll:</strong> Zoom in/out</li>
                    <li>📱 <strong>Touch:</strong> Vuốt để xoay, pinch để zoom</li>
                    <li>⌨️ <strong>Phím tắt:</strong> F (fullscreen), R (reset)</li>
                </ul>
                <p><strong>Tính năng:</strong></p>
                <ul>
                    <li>✅ Trải nghiệm 360° chất lượng cao</li>
                    <li>✅ <?= count($scenes) ?> không gian khác nhau</li>
                    <li>✅ Responsive trên mọi thiết bị</li>
                    <li>✅ Load tiles động theo độ phân giải</li>
                    <li>✅ Hotspot navigation trong view từ trên cao</li>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/105/three.min.js"></script>
    
    <script>
        // Load scenes data from PHP
        const scenes = <?= json_encode($scenes) ?>;
        
        let scene, camera, renderer, skybox;
        let isMouseDown = false;
        let mouseX = 0, mouseY = 0;
        let lon = 0, lat = 0;
        let currentSceneIndex = 4; // Mặc định là "Tổng thể - Từ trên cao"
        let hotspots = [];
        let raycaster, mouse;
        let hoveredHotspot = null;
        let tooltip;
        
        function updateStatus(message) {
            document.getElementById('status').textContent = message;
            console.log(message);
        }
        
        function updateLoadingDetail(message) {
            document.getElementById('loadingDetail').textContent = message;
        }
        
        function hideLoading() {
            document.getElementById('loading').style.display = 'none';
        }
        
        function init() {
            updateStatus('Khởi tạo VR viewer...');
            
            const container = document.getElementById('viewer');
            
            // Scene
            scene = new THREE.Scene();
            
            // Camera
            camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
            camera.position.set(0, 0, 0);
            
            // Renderer
            renderer = new THREE.WebGLRenderer({ antialias: true });
            renderer.setSize(window.innerWidth, window.innerHeight);
            renderer.setClearColor(0x000000);
            container.appendChild(renderer.domElement);
            
            // Initialize raycaster and mouse
            raycaster = new THREE.Raycaster();
            mouse = new THREE.Vector2();
            tooltip = document.getElementById('tooltip');
            
            // Controls
            setupControls();
            
            // Load first scene
            switchScene();
            
            // Start render loop
            animate();
            
            updateStatus('✅ VR viewer sẵn sàng!');
        }
        
        async function switchScene() {
            currentSceneIndex = parseInt(document.getElementById('sceneSelect').value);
            const sceneData = scenes[currentSceneIndex];
            
            updateStatus(`Đang chuyển đến: ${sceneData.name}...`);
            updateLoadingDetail('Đang load và ghép tiles...');
            
            try {
                await loadSceneWithStitching(sceneData.path, sceneData.name);
                hideLoading();
                updateStatus(`✅ ${sceneData.name} - Kéo chuột để xoay 360°`);
            } catch (error) {
                console.error('Error loading scene:', error);
                updateStatus(`❌ Lỗi load scene: ${sceneData.name}`);
                hideLoading();
            }
        }
        
        async function loadSceneWithStitching(scenePath, sceneName) {
            // Remove old skybox and hotspots
            if (skybox) {
                scene.remove(skybox);
            }
            clearHotspots();
            
            const faces = ['f', 'b', 'l', 'r', 'u', 'd'];
            const stitchedFaces = {};
            
            // Stitch each face
            for (let i = 0; i < faces.length; i++) {
                const face = faces[i];
                updateLoadingDetail(`Đang ghép face ${face.toUpperCase()} (${i+1}/6)...`);
                
                try {
                    stitchedFaces[face] = await stitchFace(scenePath, face, 'l1');
                } catch (error) {
                    console.error(`Error stitching face ${face}:`, error);
                    stitchedFaces[face] = createFallbackFace(face);
                }
            }
            
            updateLoadingDetail('Tạo cube map...');
            
            // Create materials from stitched faces
            const materials = [];
            const faceOrder = ['r', 'l', 'u', 'd', 'f', 'b'];
            
            for (const faceId of faceOrder) {
                if (stitchedFaces[faceId]) {
                    const texture = new THREE.CanvasTexture(stitchedFaces[faceId]);
                    texture.needsUpdate = true;
                    const material = new THREE.MeshBasicMaterial({ 
                        map: texture,
                        side: THREE.BackSide
                    });
                    materials.push(material);
                } else {
                    materials.push(new THREE.MeshBasicMaterial({ color: 0x333333, side: THREE.BackSide }));
                }
            }
            
            // Create skybox
            const geometry = new THREE.BoxGeometry(1000, 1000, 1000);
            skybox = new THREE.Mesh(geometry, materials);
            scene.add(skybox);
            
            // Add hotspots for current scene
            const currentScene = scenes[currentSceneIndex];
            if (currentScene.hotspots) {
                createHotspots(currentScene.hotspots);
            }
        }
        
        
        function createHotspots(hotspotsData) {
            hotspotsData.forEach(hotspotData => {
                const hotspot = createHotspot(hotspotData);
                hotspots.push(hotspot);
                scene.add(hotspot);
            });
        }
        
        function createHotspot(hotspotData) {
            const geometry = new THREE.SphereGeometry(15, 16, 16);
            const material = new THREE.MeshBasicMaterial({ 
                color: hotspotData.color || '#ffffff',
                transparent: true,
                opacity: 0.8
            });
            
            const hotspot = new THREE.Mesh(geometry, material);
            hotspot.position.set(
                hotspotData.position.x,
                hotspotData.position.y,
                hotspotData.position.z
            );
            
            hotspot.userData = {
                target: hotspotData.target,
                title: hotspotData.title,
                isHotspot: true
            };
            
            return hotspot;
        }
        
        function clearHotspots() {
            hotspots.forEach(hotspot => {
                scene.remove(hotspot);
            });
            hotspots = [];
            hoveredHotspot = null;
            hideTooltip();
        }
        
        function animateHotspots() {
            const time = Date.now() * 0.005;
            hotspots.forEach(hotspot => {
                // Chỉ animate nếu không đang hover
                if (hoveredHotspot !== hotspot) {
                    const scale = 1 + Math.sin(time + hotspot.position.x * 0.01) * 0.1;
                    hotspot.scale.setScalar(scale);
                }
                hotspot.rotation.y += 0.01;
            });
        }
        
        function onHotspotClick(targetSceneIndex) {
            if (targetSceneIndex >= 0 && targetSceneIndex < scenes.length) {
                document.getElementById('sceneSelect').value = targetSceneIndex;
                currentSceneIndex = targetSceneIndex;
                switchScene();
            }
        }
        
        async function stitchFace(scenePath, face, level) {
            const tilePositions = [
                { row: 1, col: 1 },
                { row: 1, col: 2 },
                { row: 2, col: 1 },
                { row: 2, col: 2 }
            ];
            
            const tileData = [];
            for (const pos of tilePositions) {
                const tilePath = `${scenePath}/${face}/${level}/${pos.row}/${level}_${face}_${pos.row}_${pos.col}.jpg`;
                const tile = await loadImageWithDimensions(tilePath);
                tileData.push({
                    ...pos,
                    ...tile,
                    path: tilePath
                });
            }
            
            const topRowHeight = Math.max(
                tileData.find(t => t.row === 1 && t.col === 1)?.height || 0,
                tileData.find(t => t.row === 1 && t.col === 2)?.height || 0
            );
            const bottomRowHeight = Math.max(
                tileData.find(t => t.row === 2 && t.col === 1)?.height || 0,
                tileData.find(t => t.row === 2 && t.col === 2)?.height || 0
            );
            const leftColWidth = Math.max(
                tileData.find(t => t.row === 1 && t.col === 1)?.width || 0,
                tileData.find(t => t.row === 2 && t.col === 1)?.width || 0
            );
            const rightColWidth = Math.max(
                tileData.find(t => t.row === 1 && t.col === 2)?.width || 0,
                tileData.find(t => t.row === 2 && t.col === 2)?.width || 0
            );
            
            const canvasWidth = leftColWidth + rightColWidth;
            const canvasHeight = topRowHeight + bottomRowHeight;
            
            const canvas = document.createElement('canvas');
            canvas.width = canvasWidth || 512;
            canvas.height = canvasHeight || 512;
            const ctx = canvas.getContext('2d');
            
            ctx.fillStyle = '#333';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            
            for (const tile of tileData) {
                if (tile.image) {
                    let x, y, drawWidth, drawHeight;
                    
                    if (tile.row === 1 && tile.col === 1) {
                        x = 0; y = 0; drawWidth = leftColWidth; drawHeight = topRowHeight;
                    } else if (tile.row === 1 && tile.col === 2) {
                        x = leftColWidth; y = 0; drawWidth = rightColWidth; drawHeight = topRowHeight;
                    } else if (tile.row === 2 && tile.col === 1) {
                        x = 0; y = topRowHeight; drawWidth = leftColWidth; drawHeight = bottomRowHeight;
                    } else if (tile.row === 2 && tile.col === 2) {
                        x = leftColWidth; y = topRowHeight; drawWidth = rightColWidth; drawHeight = bottomRowHeight;
                    }
                    
                    ctx.drawImage(tile.image, x, y, drawWidth, drawHeight);
                } else {
                    let x, y, drawWidth, drawHeight;
                    
                    if (tile.row === 1 && tile.col === 1) {
                        x = 0; y = 0; drawWidth = leftColWidth; drawHeight = topRowHeight;
                    } else if (tile.row === 1 && tile.col === 2) {
                        x = leftColWidth; y = 0; drawWidth = rightColWidth; drawHeight = topRowHeight;
                    } else if (tile.row === 2 && tile.col === 1) {
                        x = 0; y = topRowHeight; drawWidth = leftColWidth; drawHeight = bottomRowHeight;
                    } else if (tile.row === 2 && tile.col === 2) {
                        x = leftColWidth; y = topRowHeight; drawWidth = rightColWidth; drawHeight = bottomRowHeight;
                    }
                    
                    ctx.fillStyle = '#666';
                    ctx.fillRect(x, y, drawWidth, drawHeight);
                    ctx.fillStyle = '#fff';
                    ctx.font = `${Math.min(drawWidth, drawHeight) / 8}px Arial`;
                    ctx.textAlign = 'center';
                    ctx.fillText('?', x + drawWidth/2, y + drawHeight/2);
                }
            }
            
            if (canvas.width !== canvas.height) {
                return makeSquare(canvas);
            }
            
            return canvas;
        }
        
        function makeSquare(sourceCanvas) {
            const size = Math.max(sourceCanvas.width, sourceCanvas.height);
            const squareCanvas = document.createElement('canvas');
            squareCanvas.width = size;
            squareCanvas.height = size;
            const ctx = squareCanvas.getContext('2d');
            
            ctx.fillStyle = '#000';
            ctx.fillRect(0, 0, size, size);
            
            const offsetX = (size - sourceCanvas.width) / 2;
            const offsetY = (size - sourceCanvas.height) / 2;
            
            ctx.drawImage(sourceCanvas, offsetX, offsetY);
            
            return squareCanvas;
        }
        
        function loadImageWithDimensions(src) {
            return new Promise((resolve) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                
                img.onload = function() {
                    resolve({
                        image: img,
                        width: img.naturalWidth,
                        height: img.naturalHeight
                    });
                };
                
                img.onerror = function() {
                    resolve({
                        image: null,
                        width: 0,
                        height: 0
                    });
                };
                
                img.src = src;
            });
        }
        
        function createFallbackFace(face) {
            const canvas = document.createElement('canvas');
            canvas.width = 512;
            canvas.height = 512;
            const ctx = canvas.getContext('2d');
            
            const gradient = ctx.createLinearGradient(0, 0, 512, 512);
            gradient.addColorStop(0, '#4a90e2');
            gradient.addColorStop(1, '#2a5298');
            ctx.fillStyle = gradient;
            ctx.fillRect(0, 0, 512, 512);
            
            ctx.fillStyle = '#fff';
            ctx.font = '48px Arial';
            ctx.textAlign = 'center';
            ctx.fillText(face.toUpperCase(), 256, 256);
            
            return canvas;
        }
        
        function setupControls() {
            const canvas = renderer.domElement;
            
            canvas.addEventListener('mousedown', onMouseDown, false);
            canvas.addEventListener('mousemove', onMouseMove, false);
            canvas.addEventListener('mouseup', onMouseUp, false);
            canvas.addEventListener('wheel', onMouseWheel, false);
            canvas.addEventListener('click', onCanvasClick, false);
            canvas.addEventListener('contextmenu', onRightClick, false);
            
            canvas.addEventListener('touchstart', onTouchStart, false);
            canvas.addEventListener('touchmove', onTouchMove, false);
            canvas.addEventListener('touchend', onTouchEnd, false);
            
            document.addEventListener('keydown', onKeyDown, false);
        }
        
        function onRightClick(event) {
            event.preventDefault(); // Ngăn context menu
            
            // Lấy tọa độ hiện tại
            const x = document.getElementById('coord-x').textContent;
            const y = document.getElementById('coord-y').textContent;
            const z = document.getElementById('coord-z').textContent;
            
            // Tạo string tọa độ
            const coordString = `{ x: ${x}, y: ${y}, z: ${z} }`;
            
            // Copy vào clipboard
            navigator.clipboard.writeText(coordString).then(() => {
                // Hiển thị thông báo
                const status = document.getElementById('status');
                const originalText = status.textContent;
                status.textContent = `📋 Đã copy tọa độ: ${coordString}`;
                status.style.background = 'rgba(76, 175, 80, 0.8)';
                
                setTimeout(() => {
                    status.textContent = originalText;
                    status.style.background = 'rgba(0,0,0,0.8)';
                }, 2000);
            }).catch(() => {
                console.log('Tọa độ:', coordString);
                alert(`Tọa độ: ${coordString}`);
            });
        }
        
        function updateCoordinateDisplay(event) {
            const rect = renderer.domElement.getBoundingClientRect();
            const mouseX = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            const mouseY = -((event.clientY - rect.top) / rect.height) * 2 + 1;
            
            // Tạo ray từ camera qua mouse position
            raycaster.setFromCamera(new THREE.Vector2(mouseX, mouseY), camera);
            
            // Kiểm tra hover vào hotspot
            checkHotspotHover(event, mouseX, mouseY);
            
            // Tính toán intersection với một sphere ảo ở khoảng cách cố định
            const distance = 500; // Khoảng cách cố định để tính tọa độ
            const direction = raycaster.ray.direction.clone();
            const worldPosition = direction.multiplyScalar(distance);
            
            // Cập nhật hiển thị tọa độ
            document.getElementById('coord-x').textContent = Math.round(worldPosition.x);
            document.getElementById('coord-y').textContent = Math.round(worldPosition.y);
            document.getElementById('coord-z').textContent = Math.round(worldPosition.z);
            document.getElementById('coord-dist').textContent = Math.round(distance);
        }
        
        function checkHotspotHover(event, mouseX, mouseY) {
            // Raycast để kiểm tra hover vào hotspot
            raycaster.setFromCamera(new THREE.Vector2(mouseX, mouseY), camera);
            const intersects = raycaster.intersectObjects(hotspots);
            
            if (intersects.length > 0) {
                const hotspot = intersects[0].object;
                if (hotspot.userData.isHotspot) {
                    // Hover vào hotspot
                    if (hoveredHotspot !== hotspot) {
                        hoveredHotspot = hotspot;
                        showTooltip(event, hotspot.userData.title);
                        
                        // Thay đổi cursor
                        renderer.domElement.style.cursor = 'pointer';
                        
                        // Scale effect
                        hotspot.scale.setScalar(1.3);
                    }
                }
            } else {
                // Không hover vào hotspot nào
                if (hoveredHotspot) {
                    hideTooltip();
                    renderer.domElement.style.cursor = 'crosshair';
                    
                    // Reset scale
                    hoveredHotspot.scale.setScalar(1);
                    hoveredHotspot = null;
                }
            }
        }
        
        function showTooltip(event, text) {
            tooltip.textContent = text;
            tooltip.style.left = (event.clientX - tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = (event.clientY - tooltip.offsetHeight - 10) + 'px';
            tooltip.classList.add('show');
        }
        
        function hideTooltip() {
            tooltip.classList.remove('show');
        }
        
        function onCanvasClick(event) {
            const rect = renderer.domElement.getBoundingClientRect();
            mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;
            
            raycaster.setFromCamera(mouse, camera);
            const intersects = raycaster.intersectObjects(hotspots);
            
            if (intersects.length > 0) {
                const clickedHotspot = intersects[0].object;
                if (clickedHotspot.userData.isHotspot) {
                    console.log('Clicked hotspot:', clickedHotspot.userData.title);
                    onHotspotClick(clickedHotspot.userData.target);
                }
            }
        }
        
        function onMouseDown(event) {
            isMouseDown = true;
            mouseX = event.clientX;
            mouseY = event.clientY;
        }
        
        function onMouseMove(event) {
            // Cập nhật tọa độ hiển thị
            updateCoordinateDisplay(event);
            
            if (!isMouseDown) return;
            
            const deltaX = event.clientX - mouseX;
            const deltaY = event.clientY - mouseY;
            
            lon -= deltaX * 0.1;
            lat += deltaY * 0.1;
            lat = Math.max(-85, Math.min(85, lat));
            
            mouseX = event.clientX;
            mouseY = event.clientY;
        }
        
        function onMouseUp() {
            isMouseDown = false;
        }
        
        function onMouseWheel(event) {
            camera.fov += event.deltaY * 0.05;
            camera.fov = Math.max(30, Math.min(100, camera.fov));
            camera.updateProjectionMatrix();
        }
        
        function onTouchStart(event) {
            if (event.touches.length === 1) {
                mouseX = event.touches[0].clientX;
                mouseY = event.touches[0].clientY;
                isMouseDown = true;
            }
        }
        
        function onTouchMove(event) {
            if (event.touches.length === 1 && isMouseDown) {
                const deltaX = event.touches[0].clientX - mouseX;
                const deltaY = event.touches[0].clientY - mouseY;
                
                lon -= deltaX * 0.1;
                lat += deltaY * 0.1;
                lat = Math.max(-85, Math.min(85, lat));
                
                mouseX = event.touches[0].clientX;
                mouseY = event.touches[0].clientY;
            }
            event.preventDefault();
        }
        
        function onTouchEnd() {
            isMouseDown = false;
        }
        
        function onKeyDown(event) {
            switch(event.key.toLowerCase()) {
                case 'f':
                    toggleFullscreen();
                    break;
                case 'r':
                    resetView();
                    break;
                case 'arrowleft':
                    previousScene();
                    break;
                case 'arrowright':
                    nextScene();
                    break;
            }
        }
        
        function animate() {
            requestAnimationFrame(animate);
            
            const phi = (90 - lat) * Math.PI / 180;
            const theta = lon * Math.PI / 180;
            
            camera.lookAt(
                Math.sin(phi) * Math.cos(theta),
                Math.cos(phi),
                Math.sin(phi) * Math.sin(theta)
            );
            
            animateHotspots();
            
            renderer.render(scene, camera);
        }
        
        function zoomIn() {
            camera.fov = Math.max(camera.fov - 10, 30);
            camera.updateProjectionMatrix();
        }
        
        function zoomOut() {
            camera.fov = Math.min(camera.fov + 10, 100);
            camera.updateProjectionMatrix();
        }
        
        function resetView() {
            lon = 0;
            lat = 0;
            camera.fov = 75;
            camera.updateProjectionMatrix();
        }
        
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }
        }
        
        function showInfo() {
            document.getElementById('info-popup').classList.remove('hidden');
        }
        
        function hideInfo() {
            document.getElementById('info-popup').classList.add('hidden');
        }
        
        function previousScene() {
            const select = document.getElementById('sceneSelect');
            if (select.selectedIndex > 0) {
                select.selectedIndex--;
                switchScene();
            }
        }
        
        function nextScene() {
            const select = document.getElementById('sceneSelect');
            if (select.selectedIndex < select.options.length - 1) {
                select.selectedIndex++;
                switchScene();
            }
        }
        
        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
        
        document.addEventListener('DOMContentLoaded', init);
    </script>
</body>
</html>