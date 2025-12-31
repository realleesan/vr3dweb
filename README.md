# VR Real Estate Demo

Demo website bất động sản với trải nghiệm 360° tương tác.

## Tính năng

- ✅ Viewer 360° với Three.js + Panolens.js
- ✅ Hotspot navigation và thông tin
- ✅ Responsive design (desktop/tablet/mobile)
- ✅ Map overlay với điểm chuyển scene
- ✅ Zoom controls và fullscreen
- ✅ PHP backend API (chuẩn bị mở rộng)

## Cài đặt

### Yêu cầu
- PHP 7.4+ 
- Web server (Apache/Nginx) hoặc PHP built-in server
- Browser hỗ trợ WebGL

## Cấu trúc file

```
vr-real-estate-demo/
├── index.php              # Trang chính
├── css/                   # Stylesheets
├── js/                    # JavaScript files
├── assets/                # Images và data
├── api/                   # PHP API endpoints
└── README.md
```

## Cấu hình

### Thay đổi scenes
Chỉnh sửa file `assets/data/scenes.json`:

```json
{
  "scenes": [
    {
      "id": "scene-id",
      "name": "Tên scene",
      "panorama": "assets/images/panoramas/scene.jpg",
      "hotspots": [...]
    }
  ]
}
```

### Thêm ảnh panorama
1. **Ảnh thường**: Copy ảnh 360° vào `assets/images/panoramas/`
2. **Tiled panorama**: Copy folder `.tiles` vào `assets/images/panoramas/`
3. Cập nhật đường dẫn trong `scenes.json`
4. Ảnh khuyến nghị: 6000x3000px, định dạng equirectangular

### Cấu hình Tiled Panorama (khuyến nghị cho ảnh chất lượng cao)
```json
{
  "id": "scene-id",
  "panorama": "assets/images/panoramas/scene.tiles",
  "tiled": true,
  "tileExtension": "jpg",
  "maxLevel": 4,
  "tileResolution": 512,
  "fallback": "assets/images/panoramas/scene.tiles/preview.jpg"
}
```

Xem chi tiết: [docs/tiledPanoramaGuide.md](docs/tiledPanoramaGuide.md)

### Thay logo và map
- Logo: `assets/images/ui/logo.png`
- Sơ đồ: `assets/images/ui/map.jpg`

## API Endpoints

- `api/scenes.php` - Lấy dữ liệu scenes
- Có thể mở rộng thêm endpoints khác

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Debug

Trên localhost, mở Console và sử dụng:
```javascript
debug.switchScene('scene-id')
debug.showInfo('Title', 'Description')
debug.toggleMap()
```

## Mở rộng

1. **Admin Panel**: Quản lý scenes, hotspots
2. **Database**: Chuyển từ JSON sang MySQL
3. **More Features**: VR mode, measurements, floor plans
4. **SEO**: Meta tags, structured data

## Liên hệ

Demo được tạo cho khách hàng bất động sản.
Có thể mở rộng thêm tính năng theo yêu cầu.