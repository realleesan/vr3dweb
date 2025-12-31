// Cấu hình chính cho VR Viewer
const CONFIG = {
    // Cài đặt viewer
    viewer: {
        autoRotate: false,
        autoRotateSpeed: 0.5,
        enableZoom: true,
        enablePan: true,
        minFov: 30,
        maxFov: 100,
        initialFov: 75
    },
    
    // Cài đặt hotspot
    hotspot: {
        size: 0.05,
        hoverScale: 1.2,
        clickScale: 0.9,
        animationDuration: 300
    },
    
    // Cài đặt transition
    transition: {
        duration: 1000,
        easing: 'easeInOutQuad'
    },
    
    // Đường dẫn assets
    paths: {
        panoramas: 'assets/images/panoramas/',
        tiledPanoramas: 'panos/',
        icons: 'assets/images/icons/',
        ui: 'assets/images/ui/'
    },
    
    // Cài đặt loading
    loading: {
        showProgress: true,
        minLoadTime: 1000 // Thời gian tối thiểu hiển thị loading
    }
};

// Utility functions
const Utils = {
    // Hiển thị loading với progress
    showLoading: (show = true) => {
        const loadingScreen = document.getElementById('loading-screen');
        if (loadingScreen) {
            if (show) {
                loadingScreen.style.display = 'flex';
                console.log('Loading screen shown');
            } else {
                loadingScreen.style.display = 'none';
                console.log('Loading screen hidden');
            }
        } else {
            console.error('Loading screen element not found');
        }
    },
    
    // Cập nhật progress bar
    updateProgress: (percent) => {
        const progressFill = document.getElementById('progress-fill');
        if (progressFill) {
            progressFill.style.width = percent + '%';
        }
    },
    
    // Hiển thị popup thông tin
    showInfoPopup: (title, description) => {
        const popup = document.getElementById('info-popup');
        const titleEl = document.getElementById('popup-title');
        const descEl = document.getElementById('popup-description');
        
        titleEl.textContent = title;
        descEl.textContent = description;
        popup.classList.remove('hidden');
    },
    
    // Ẩn popup
    hideInfoPopup: () => {
        const popup = document.getElementById('info-popup');
        popup.classList.add('hidden');
    },
    
    // Toggle map overlay
    toggleMap: () => {
        const mapOverlay = document.getElementById('map-overlay');
        mapOverlay.classList.toggle('hidden');
    },
    
    // Chuyển scene
    switchScene: (sceneId) => {
        if (window.vrViewer) {
            window.vrViewer.switchToScene(sceneId);
        }
    },
    
    // Kiểm tra device
    isMobile: () => {
        return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    },
    
    // Kiểm tra touch device
    isTouchDevice: () => {
        return 'ontouchstart' in window || navigator.maxTouchPoints > 0;
    },
    
    // Fullscreen toggle
    toggleFullscreen: () => {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen().catch(err => {
                console.log('Không thể vào chế độ toàn màn hình:', err);
            });
        } else {
            document.exitFullscreen();
        }
    },
    
    // Format số
    formatNumber: (num) => {
        return new Intl.NumberFormat('vi-VN').format(num);
    },
    
    // Debounce function
    debounce: (func, wait) => {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
};

// Export cho global scope
window.CONFIG = CONFIG;
window.Utils = Utils;