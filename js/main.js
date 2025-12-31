// Main application logic
class VRApp {
    constructor() {
        this.viewer = null;
        this.isInitialized = false;
        
        this.init();
    }
    
    init() {
        // Đợi DOM load xong
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.initApp());
        } else {
            this.initApp();
        }
    }
    
    initApp() {
        console.log('Khởi tạo VR Real Estate Demo...');
        
        // Kiểm tra browser support
        if (!this.checkBrowserSupport()) {
            this.showUnsupportedBrowser();
            return;
        }
        
        // Setup UI event listeners
        this.setupUIEventListeners();
        
        // Khởi tạo viewer
        this.initViewer();
        
        // Setup mobile optimizations
        if (Utils.isMobile()) {
            this.setupMobileOptimizations();
        }
        
        this.isInitialized = true;
        console.log('VR App initialized successfully');
    }
    
    checkBrowserSupport() {
        // Kiểm tra WebGL support
        const canvas = document.createElement('canvas');
        const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
        
        if (!gl) {
            return false;
        }
        
        // Kiểm tra các API cần thiết
        return !!(window.requestAnimationFrame && window.File && window.FileReader);
    }
    
    showUnsupportedBrowser() {
        const container = document.getElementById('viewer-container');
        container.innerHTML = `
            <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #1e3c72; color: white; text-align: center; padding: 20px;">
                <div>
                    <h2>Trình duyệt không được hỗ trợ</h2>
                    <p>Vui lòng sử dụng Chrome, Firefox, Safari hoặc Edge phiên bản mới nhất để xem demo này.</p>
                    <p>Trình duyệt cần hỗ trợ WebGL để hiển thị nội dung 360°.</p>
                </div>
            </div>
        `;
        Utils.showLoading(false);
    }
    
    initViewer() {
        const container = document.getElementById('viewer-container');
        if (!container) {
            console.error('Không tìm thấy viewer container');
            return;
        }
        
        try {
            this.viewer = new VRViewer(container);
            window.vrViewer = this.viewer; // Global access
        } catch (error) {
            console.error('Lỗi khởi tạo viewer:', error);
            this.showError('Có lỗi xảy ra khi khởi tạo viewer. Vui lòng refresh trang.');
        }
    }
    
    setupUIEventListeners() {
        // Fullscreen button
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        if (fullscreenBtn) {
            fullscreenBtn.addEventListener('click', Utils.toggleFullscreen);
        }
        
        // Map toggle button
        const mapToggleBtn = document.getElementById('map-toggle-btn');
        if (mapToggleBtn) {
            mapToggleBtn.addEventListener('click', Utils.toggleMap);
        }
        
        // Popup close button
        const popupClose = document.querySelector('.popup-close');
        if (popupClose) {
            popupClose.addEventListener('click', Utils.hideInfoPopup);
        }
        
        // Map close button
        const mapClose = document.querySelector('.map-close');
        if (mapClose) {
            mapClose.addEventListener('click', Utils.toggleMap);
        }
        
        // Map points click
        this.setupMapPointsListeners();
        
        // Click outside popup to close
        const popup = document.getElementById('info-popup');
        if (popup) {
            popup.addEventListener('click', (e) => {
                if (e.target === popup) {
                    Utils.hideInfoPopup();
                }
            });
        }
        
        // Click outside map to close
        const mapOverlay = document.getElementById('map-overlay');
        if (mapOverlay) {
            mapOverlay.addEventListener('click', (e) => {
                if (e.target === mapOverlay) {
                    Utils.toggleMap();
                }
            });
        }
        
        // Fullscreen change event
        document.addEventListener('fullscreenchange', this.onFullscreenChange.bind(this));
        
        // Window resize
        window.addEventListener('resize', Utils.debounce(this.onWindowResize.bind(this), 250));
        
        // Prevent context menu on viewer
        const viewerContainer = document.getElementById('viewer-container');
        if (viewerContainer) {
            viewerContainer.addEventListener('contextmenu', (e) => e.preventDefault());
        }
    }
    
    setupMapPointsListeners() {
        const mapPoints = document.querySelectorAll('.map-point');
        mapPoints.forEach(point => {
            point.addEventListener('click', (e) => {
                const sceneId = e.currentTarget.dataset.scene;
                if (sceneId && this.viewer) {
                    this.viewer.switchToScene(sceneId);
                    Utils.toggleMap(); // Đóng map sau khi chọn
                }
            });
        });
    }
    
    setupMobileOptimizations() {
        // Disable zoom on double tap
        let lastTouchEnd = 0;
        document.addEventListener('touchend', (e) => {
            const now = (new Date()).getTime();
            if (now - lastTouchEnd <= 300) {
                e.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
        
        // Prevent pull-to-refresh
        document.body.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1 && window.scrollY === 0) {
                e.preventDefault();
            }
        }, { passive: false });
        
        document.body.addEventListener('touchmove', (e) => {
            if (e.touches.length === 1 && window.scrollY === 0) {
                e.preventDefault();
            }
        }, { passive: false });
        
        // Add mobile-specific classes
        document.body.classList.add('mobile-device');
        
        // Optimize for mobile performance
        if (this.viewer && this.viewer.viewer) {
            this.viewer.viewer.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        }
    }
    
    onFullscreenChange() {
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        if (fullscreenBtn) {
            const isFullscreen = !!document.fullscreenElement;
            fullscreenBtn.innerHTML = isFullscreen ? '<span>⛶</span>' : '<span>⛶</span>';
            fullscreenBtn.title = isFullscreen ? 'Thoát toàn màn hình' : 'Toàn màn hình';
        }
    }
    
    onWindowResize() {
        if (this.viewer && this.viewer.viewer) {
            this.viewer.viewer.onWindowResize();
        }
    }
    
    showError(message) {
        const container = document.getElementById('viewer-container');
        container.innerHTML = `
            <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #1e3c72; color: white; text-align: center; padding: 20px;">
                <div>
                    <h2>Có lỗi xảy ra</h2>
                    <p>${message}</p>
                    <button onclick="location.reload()" style="background: #fff; color: #1e3c72; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; margin-top: 15px;">
                        Thử lại
                    </button>
                </div>
            </div>
        `;
        Utils.showLoading(false);
    }
    
    // Public methods
    getViewer() {
        return this.viewer;
    }
    
    isReady() {
        return this.isInitialized && this.viewer;
    }
}

// Initialize app when script loads
const vrApp = new VRApp();

// Global access
window.vrApp = vrApp;

// Debug helpers (chỉ trong development)
if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
    window.debug = {
        app: vrApp,
        viewer: () => vrApp.getViewer(),
        config: CONFIG,
        utils: Utils,
        switchScene: (sceneId) => {
            if (vrApp.getViewer()) {
                vrApp.getViewer().switchToScene(sceneId);
            }
        },
        showInfo: (title, desc) => Utils.showInfoPopup(title, desc),
        toggleMap: Utils.toggleMap,
        hideLoading: () => Utils.showLoading(false),
        showLoading: () => Utils.showLoading(true)
    };
    
    console.log('Debug helpers available in window.debug');
    console.log('Use debug.hideLoading() to force hide loading screen');
}