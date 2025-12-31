// VR Viewer Class sử dụng Three.js và Panolens
class VRViewer {
    constructor(container) {
        this.container = container;
        this.viewer = null;
        this.scenes = {};
        this.currentScene = null;
        this.hotspots = [];
        this.isLoading = false;
        
        this.init();
    }
    
    init() {
        // Khởi tạo Panolens viewer
        this.viewer = new PANOLENS.Viewer({
            container: this.container,
            autoRotate: CONFIG.viewer.autoRotate,
            autoRotateSpeed: CONFIG.viewer.autoRotateSpeed,
            controlBar: false, // Ẩn control bar mặc định
            enableReticle: false,
            dwellTime: 1500,
            cameraFov: CONFIG.viewer.initialFov,
            reverseDragging: false
        });
        
        // Cài đặt camera controls
        this.setupCameraControls();
        
        // Load scenes từ data
        this.loadScenes();
        
        // Setup event listeners
        this.setupEventListeners();
    }
    
    setupCameraControls() {
        const controls = this.viewer.getCamera().controls;
        if (controls) {
            controls.enableZoom = CONFIG.viewer.enableZoom;
            controls.enablePan = CONFIG.viewer.enablePan;
            controls.minDistance = 1;
            controls.maxDistance = 1;
            controls.minPolarAngle = 0;
            controls.maxPolarAngle = Math.PI;
        }
    }
    
    async loadScenes() {
        try {
            Utils.showLoading(true);
            Utils.updateProgress(10);
            
            const scenesData = window.SCENES_DATA;
            if (!scenesData || !scenesData.scenes) {
                throw new Error('Không thể load dữ liệu scenes');
            }
            
            console.log('Loading scenes:', scenesData.scenes.length);
            
            let loadedCount = 0;
            const totalScenes = scenesData.scenes.length;
            
            // Load từng scene
            for (const sceneData of scenesData.scenes) {
                try {
                    await this.createScene(sceneData);
                    loadedCount++;
                    const progress = 10 + (loadedCount / totalScenes) * 80;
                    Utils.updateProgress(progress);
                    console.log(`Scene ${sceneData.id} loaded (${loadedCount}/${totalScenes})`);
                } catch (error) {
                    console.error(`Failed to load scene ${sceneData.id}:`, error);
                    // Continue loading other scenes
                    loadedCount++;
                    Utils.updateProgress(10 + (loadedCount / totalScenes) * 80);
                }
            }
            
            // Chuyển đến scene đầu tiên
            if (scenesData.scenes.length > 0) {
                console.log('Switching to first scene:', scenesData.scenes[0].id);
                this.switchToScene(scenesData.scenes[0].id);
            }
            
            Utils.updateProgress(100);
            console.log('All scenes loaded, hiding loading screen');
            
            // Hide loading screen after a short delay
            setTimeout(() => {
                Utils.showLoading(false);
            }, 1000);
            
        } catch (error) {
            console.error('Lỗi khi load scenes:', error);
            Utils.showLoading(false);
            alert('Có lỗi xảy ra khi tải nội dung. Vui lòng thử lại.');
        }
    }
    
    async createScene(sceneData) {
        return new Promise((resolve, reject) => {
            let panorama;
            
            // Kiểm tra xem có phải tiled panorama không
            if (sceneData.panorama.endsWith('.tiles') || sceneData.tiled === true) {
                // Tạo tiled panorama
                panorama = this.createTiledPanorama(sceneData);
            } else {
                // Tạo panorama thường
                panorama = new PANOLENS.ImagePanorama(sceneData.panorama);
            }
            
            // Event listeners cho panorama
            panorama.addEventListener('load', () => {
                console.log(`Scene ${sceneData.id} loaded successfully`);
                resolve();
            });
            
            panorama.addEventListener('error', (event) => {
                console.error(`Lỗi load scene ${sceneData.id}:`, event);
                // Tạo fallback panorama
                const fallbackPanorama = this.createFallbackPanorama(sceneData.name);
                this.scenes[sceneData.id] = {
                    panorama: fallbackPanorama,
                    data: sceneData,
                    hotspots: []
                };
                resolve();
            });
            
            // Thêm vào viewer
            this.viewer.add(panorama);
            
            // Lưu scene data
            this.scenes[sceneData.id] = {
                panorama: panorama,
                data: sceneData,
                hotspots: []
            };
            
            // Tạo hotspots cho scene này
            this.createHotspotsForScene(sceneData);
        });
    }
    
    createTiledPanorama(sceneData) {
        // Kiểm tra loại tiled panorama
        if (this.isCubeMapTiles(sceneData.panorama)) {
            return this.createTiledPanorama(sceneData);
        } else {
            return this.createEquirectangularTiles(sceneData);
        }
    }
    
    isCubeMapTiles(panoramaPath) {
        // Kiểm tra xem có phải cube map tiles không (có folder b,d,f,l,r,u)
        return panoramaPath.includes('.tiles') && 
               (panoramaPath.includes('360_') || panoramaPath.includes('AK_'));
    }
    
    createTiledPanorama(sceneData) {
        // Với cube map tiles từ Krpano, chúng ta sẽ sử dụng preview image
        // vì Panolens.js không hỗ trợ trực tiếp cube map tiles
        const fallbackPath = sceneData.fallback || `${sceneData.panorama}/preview.jpg`;
        
        console.log(`Creating panorama from preview: ${fallbackPath}`);
        
        // Tạo panorama từ preview image
        const panorama = new PANOLENS.ImagePanorama(fallbackPath);
        
        // Thêm thông tin debug
        panorama.addEventListener('load', () => {
            console.log(`✅ Tiled panorama loaded: ${sceneData.id}`);
        });
        
        panorama.addEventListener('error', (event) => {
            console.error(`❌ Failed to load tiled panorama: ${sceneData.id}`, event);
        });
        
        return panorama;
    }
    
    createFallbackPanorama(sceneName) {
        // Tạo panorama fallback khi không load được ảnh
        const canvas = document.createElement('canvas');
        canvas.width = 2048;
        canvas.height = 1024;
        const ctx = canvas.getContext('2d');
        
        // Gradient background
        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height);
        gradient.addColorStop(0, '#87CEEB');
        gradient.addColorStop(1, '#98FB98');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Text
        ctx.fillStyle = '#333';
        ctx.font = '48px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(`${sceneName}`, canvas.width / 2, canvas.height / 2);
        ctx.font = '24px Arial';
        ctx.fillText('(Ảnh demo - chờ cập nhật)', canvas.width / 2, canvas.height / 2 + 60);
        
        return new PANOLENS.ImagePanorama(canvas.toDataURL());
    }
    
    createHotspotsForScene(sceneData) {
        if (!sceneData.hotspots) return;
        
        sceneData.hotspots.forEach(hotspotData => {
            const hotspot = this.createHotspot(hotspotData);
            if (hotspot) {
                this.scenes[sceneData.id].hotspots.push(hotspot);
                this.scenes[sceneData.id].panorama.add(hotspot);
            }
        });
    }
    
    createHotspot(hotspotData) {
        let hotspot;
        
        if (hotspotData.type === 'navigation') {
            // Navigation hotspot - chuyển scene (không dùng icon file để tránh lỗi process)
            hotspot = new PANOLENS.Infospot(CONFIG.hotspot.size * 1.5);
            hotspot.position.set(hotspotData.position.x, hotspotData.position.y, hotspotData.position.z);
            
            // Tạo texture màu cho navigation hotspot
            const canvas = document.createElement('canvas');
            canvas.width = canvas.height = 64;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#ff6b35';
            ctx.fillRect(0, 0, 64, 64);
            ctx.fillStyle = '#fff';
            ctx.font = '32px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('→', 32, 42);
            
            const texture = new THREE.CanvasTexture(canvas);
            hotspot.material.map = texture;
            
            hotspot.addEventListener('click', () => {
                this.switchToScene(hotspotData.target);
            });
            
        } else if (hotspotData.type === 'info') {
            // Info hotspot - hiển thị thông tin
            hotspot = new PANOLENS.Infospot(CONFIG.hotspot.size);
            hotspot.position.set(hotspotData.position.x, hotspotData.position.y, hotspotData.position.z);
            
            // Tạo texture màu cho info hotspot
            const canvas = document.createElement('canvas');
            canvas.width = canvas.height = 64;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#4a90e2';
            ctx.fillRect(0, 0, 64, 64);
            ctx.fillStyle = '#fff';
            ctx.font = '32px Arial';
            ctx.textAlign = 'center';
            ctx.fillText('i', 32, 42);
            
            const texture = new THREE.CanvasTexture(canvas);
            hotspot.material.map = texture;
            
            hotspot.addEventListener('click', () => {
                Utils.showInfoPopup(hotspotData.title, hotspotData.description);
            });
        }
        
        if (hotspot) {
            // Thêm hover effects
            hotspot.addEventListener('hoverenter', () => {
                hotspot.scale.setScalar(CONFIG.hotspot.hoverScale);
            });
            
            hotspot.addEventListener('hoverleave', () => {
                hotspot.scale.setScalar(1);
            });
            
            // Thêm title tooltip
            if (hotspotData.title) {
                hotspot.title = hotspotData.title;
            }
        }
        
        return hotspot;
    }
    
    switchToScene(sceneId) {
        if (!this.scenes[sceneId] || this.isLoading) {
            console.warn(`Scene ${sceneId} không tồn tại hoặc đang loading`);
            return;
        }
        
        this.isLoading = true;
        const scene = this.scenes[sceneId];
        
        // Cập nhật UI
        const sceneSelect = document.getElementById('scene-select');
        if (sceneSelect) {
            sceneSelect.value = sceneId;
        }
        
        // Chuyển scene với transition
        this.viewer.setPanorama(scene.panorama);
        
        // Cập nhật current scene
        this.currentScene = sceneId;
        
        // Reset loading state sau transition
        setTimeout(() => {
            this.isLoading = false;
        }, CONFIG.transition.duration);
        
        console.log(`Switched to scene: ${sceneId}`);
    }
    
    setupEventListeners() {
        // Zoom controls
        const zoomInBtn = document.getElementById('zoom-in');
        const zoomOutBtn = document.getElementById('zoom-out');
        
        if (zoomInBtn) {
            zoomInBtn.addEventListener('click', () => this.zoomIn());
        }
        
        if (zoomOutBtn) {
            zoomOutBtn.addEventListener('click', () => this.zoomOut());
        }
        
        // Scene selector
        const sceneSelect = document.getElementById('scene-select');
        if (sceneSelect) {
            sceneSelect.addEventListener('change', (e) => {
                this.switchToScene(e.target.value);
            });
        }
        
        // Keyboard controls
        document.addEventListener('keydown', (e) => {
            switch(e.key) {
                case '+':
                case '=':
                    this.zoomIn();
                    break;
                case '-':
                    this.zoomOut();
                    break;
                case 'f':
                case 'F':
                    Utils.toggleFullscreen();
                    break;
                case 'm':
                case 'M':
                    Utils.toggleMap();
                    break;
            }
        });
    }
    
    zoomIn() {
        const camera = this.viewer.getCamera();
        const newFov = Math.max(camera.fov - 10, CONFIG.viewer.minFov);
        camera.fov = newFov;
        camera.updateProjectionMatrix();
    }
    
    zoomOut() {
        const camera = this.viewer.getCamera();
        const newFov = Math.min(camera.fov + 10, CONFIG.viewer.maxFov);
        camera.fov = newFov;
        camera.updateProjectionMatrix();
    }
    
    // Public methods
    getCurrentScene() {
        return this.currentScene;
    }
    
    getSceneData(sceneId) {
        return this.scenes[sceneId]?.data;
    }
    
    getAllScenes() {
        return Object.keys(this.scenes);
    }
}

// Export cho global scope
window.VRViewer = VRViewer;