# CẤU TRÚC FILE DEMO - WEBSITE BẤT ĐỘNG SẢN VR 3D

## Cấu trúc thư mục tổng thể

```
vr-real-estate-demo/
├── index.php                 # Trang chính (PHP + HTML)
├── css/
│   ├── style.css             # CSS chính
│   └── responsive.css        # CSS responsive
├── js/
│   ├── libs/                 # Thư viện bên ngoài
│   │   ├── three.min.js      # Three.js
│   │   └── panolens.min.js   # Panolens.js
│   ├── config.js             # Cấu hình scenes và hotspots
│   ├── viewer.js             # Logic hiển thị 360°
│   └── main.js               # Logic chính
├── assets/
│   ├── images/
│   │   ├── panoramas/        # Ảnh 360° (do khách cung cấp)
│   │   │   ├── scene1.jpg
│   │   │   └── scene2.jpg
│   │   ├── icons/            # Icon hotspot
│   │   │   ├── arrow.png
│   │   │   └── info.png
│   │   └── ui/               # Giao diện
│   │       ├── logo.png
│   │       └── map.jpg
│   └── data/
│       └── scenes.json       # Dữ liệu cấu hình
├── api/                      # PHP API endpoints
│   ├── config.php           # Cấu hình database
│   └── scenes.php           # API lấy dữ liệu scenes
└── README.md                # Hướng dẫn cài đặt
```

## Chi tiết từng file chính

### 1. Frontend Core Files

#### `index.php`
- File chính kết hợp PHP + HTML
- Xử lý logic PHP (load config, API calls)
- Layout HTML với container cho viewer 360°
- UI controls (zoom, fullscreen, map toggle)
- Loading screen
- Popup thông tin hotspot

#### `css/style.css`
- Styling cho viewer container
- UI controls styling
- Popup modal styling
- Loading animation

#### `css/responsive.css`
- Mobile responsive
- Tablet responsive
- Touch controls optimization

### 2. JavaScript Files

#### `js/config.js`
```javascript
// Cấu hình scenes và hotspots
const SCENES_CONFIG = {
  scene1: {
    panorama: 'assets/images/panoramas/scene1.jpg',
    hotspots: [...]
  },
  scene2: {
    panorama: 'assets/images/panoramas/scene2.jpg', 
    hotspots: [...]
  }
};
```

#### `js/viewer.js`
- Khởi tạo Three.js scene
- Load panorama với Panolens
- Xử lý hotspot interactions
- Scene transitions

#### `js/main.js`
- Event handlers
- UI controls logic
- Mobile touch handling
- API calls (nếu cần)

### 3. Assets Structure

#### `assets/images/panoramas/`
- `scene1.jpg` - Panorama cảnh 1 (6000x3000px khuyến nghị)
- `scene2.jpg` - Panorama cảnh 2

#### `assets/images/icons/`
- `arrow.png` - Icon chuyển cảnh
- `info.png` - Icon thông tin
- `navigation.png` - Icon điều hướng

#### `assets/data/scenes.json`
```json
{
  "scenes": [
    {
      "id": "scene1",
      "name": "Phòng khách",
      "panorama": "assets/images/panoramas/scene1.jpg",
      "hotspots": [
        {
          "type": "navigation",
          "position": { "x": 100, "y": 0, "z": -500 },
          "target": "scene2",
          "icon": "arrow.png"
        },
        {
          "type": "info", 
          "position": { "x": -200, "y": 50, "z": 300 },
          "title": "Sofa cao cấp",
          "description": "Bộ sofa nhập khẩu từ Italy...",
          "icon": "info.png"
        }
      ]
    }
  ]
}
```

### 4. PHP Backend (Chuẩn bị mở rộng)

#### `api/config.php`
- Database connection (MariaDB)
- Environment variables
- Shared functions

#### `api/scenes.php`
- API endpoint trả dữ liệu scenes
- Hiện tại đọc từ JSON
- Sau này có thể kết nối database
- CORS headers và error handling

## Tính năng demo chính

### 1. Viewer 360°
- ✅ Xoay trái/phải bằng mouse/touch
- ✅ Zoom in/out bằng scroll/pinch
- ✅ Fullscreen mode
- ✅ Auto-rotation (tùy chọn)

### 2. Hotspot System
- ✅ Navigation hotspots (chuyển scene)
- ✅ Info hotspots (hiển thị popup)
- ✅ Hover effects
- ✅ Click animations

### 3. UI Controls
- ✅ Scene navigation menu
- ✅ Minimap toggle
- ✅ Zoom controls
- ✅ Fullscreen toggle
- ✅ Loading progress

### 4. Responsive Design
- ✅ Desktop optimization
- ✅ Tablet friendly
- ✅ Mobile touch controls
- ✅ Portrait/landscape support

## Thời gian ước tính

- **Setup & cấu trúc**: 2 giờ
- **Viewer 360° cơ bản**: 4 giờ  
- **Hotspot system**: 3 giờ
- **UI & responsive**: 3 giờ
- **Testing & polish**: 2 giờ

**Tổng: ~14 giờ** (2 ngày làm việc)

## Yêu cầu từ khách hàng

### Cần cung cấp:
- 2 ảnh panorama 360° (định dạng equirectangular)
- Logo công ty
- Thông tin hotspots (vị trí, nội dung)
- Màu sắc brand (nếu có)

### Không cần:
- ❌ Dựng 3D models
- ❌ Chụp/xử lý ảnh 360°
- ❌ Admin panel (phase 1)
- ❌ Database setup (dùng JSON)

## Mở rộng sau demo

1. **Admin Panel**: Quản lý scenes, hotspots
2. **Database**: Chuyển từ JSON sang MariaDB
3. **More Scenes**: Thêm nhiều không gian
4. **Advanced Features**: VR mode, measurements, floor plans
5. **SEO**: Meta tags, structured data
6. **Analytics**: Tracking user interactions