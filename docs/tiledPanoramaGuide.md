# Hướng dẫn sử dụng Tiled Panorama (.tiles)

## Tiled Panorama là gì?

Tiled Panorama là kỹ thuật chia ảnh 360° thành nhiều tile nhỏ theo các mức độ phân giải khác nhau (pyramid structure). Điều này cho phép:

- **Load nhanh hơn**: Chỉ load tile cần thiết cho vùng đang xem
- **Hỗ trợ ảnh siêu nét**: Có thể xử lý ảnh 8K, 16K mà không lag
- **Tiết kiệm băng thông**: Không cần tải toàn bộ ảnh cùng lúc
- **Zoom mượt mà**: Tự động load tile độ phân giải cao khi zoom

## Cấu trúc folder .tiles

```
scene-name.tiles/
├── 1/                    # Level 1 (độ phân giải thấp nhất)
│   ├── 0_0.jpg          # Tile hàng 0, cột 0
│   ├── 0_1.jpg          # Tile hàng 0, cột 1
│   ├── 1_0.jpg          # Tile hàng 1, cột 0
│   └── 1_1.jpg          # Tile hàng 1, cột 1
├── 2/                    # Level 2
│   ├── 0_0.jpg
│   ├── 0_1.jpg
│   ├── 0_2.jpg
│   ├── 0_3.jpg
│   ├── 1_0.jpg
│   └── ...
├── 3/                    # Level 3 (độ phân giải cao hơn)
├── 4/                    # Level 4
├── 5/                    # Level 5 (độ phân giải cao nhất)
├── preview.jpg           # Ảnh preview nhỏ (tùy chọn)
└── config.json           # Cấu hình (tùy chọn)
```

## Cách tích hợp vào dự án

### 1. Upload folder .tiles

Copy folder `.tiles` vào thư mục `assets/images/panoramas/`:

```
assets/images/panoramas/
├── living-room.tiles/
│   ├── 1/
│   ├── 2/
│   ├── 3/
│   └── preview.jpg
└── bedroom.tiles/
    ├── 1/
    ├── 2/
    └── preview.jpg
```

### 2. Cập nhật scenes.json

```json
{
  "scenes": [
    {
      "id": "living-room",
      "name": "Phòng khách",
      "panorama": "assets/images/panoramas/living-room.tiles",
      "tiled": true,
      "tileExtension": "jpg",
      "maxLevel": 5,
      "tileResolution": 512,
      "fallback": "assets/images/panoramas/living-room.tiles/preview.jpg",
      "hotspots": [...]
    }
  ]
}
```

### 3. Các tham số cấu hình

- **`tiled: true`** - Bật chế độ tiled panorama
- **`tileExtension`** - Định dạng file tile (jpg, png, webp)
- **`maxLevel`** - Số level tối đa (thường 3-6)
- **`tileResolution`** - Kích thước mỗi tile (thường 256, 512, 1024)
- **`fallback`** - Ảnh dự phòng khi load tile thất bại
- **`cubeResolution`** - Độ phân giải cube map (tùy chọn)

## Cách tạo Tiled Panorama

### Sử dụng công cụ chuyên dụng:

1. **Krpano Tools** (khuyến nghị)
   - Download: krpano.com
   - Command: `krpanotools makepano input.jpg`

2. **PTGui Pro**
   - Export → Google Street View tiles

3. **Pano2VR**
   - Output → HTML5 → Tiles

### Tự tạo bằng script:

```bash
# Sử dụng ImageMagick
convert input.jpg -resize 4096x2048 level1.jpg
convert level1.jpg -crop 512x512 tiles/1/tile_%d.jpg

# Tạo các level khác
convert input.jpg -resize 8192x4096 level2.jpg
convert level2.jpg -crop 512x512 tiles/2/tile_%d.jpg
```

## Kiểm tra tiled panorama

### 1. Cấu trúc file đúng:
```bash
# Kiểm tra có đủ level không
ls assets/images/panoramas/scene.tiles/

# Kiểm tra tile trong level
ls assets/images/panoramas/scene.tiles/1/
```

### 2. Test trong browser:
```javascript
// Mở Console và test
debug.switchScene('scene-id');

// Kiểm tra có load được không
console.log(vrApp.getViewer().scenes);
```

## Troubleshooting

### Lỗi thường gặp:

1. **Không load được tile**
   - Kiểm tra đường dẫn file
   - Kiểm tra CORS headers
   - Kiểm tra tên file tile đúng format

2. **Load chậm**
   - Giảm `tileResolution`
   - Giảm `maxLevel`
   - Tối ưu ảnh (compression)

3. **Ảnh bị vỡ**
   - Kiểm tra tile có đúng kích thước không
   - Kiểm tra equirectangular projection

### Debug commands:

```javascript
// Kiểm tra scene hiện tại
debug.viewer().getCurrentScene();

// Kiểm tra data scene
debug.viewer().getSceneData('scene-id');

// Force reload scene
debug.switchScene('scene-id');
```

## Performance Tips

1. **Tối ưu kích thước tile**: 512x512 là optimal cho web
2. **Compression**: Sử dụng JPEG quality 85-90%
3. **Progressive JPEG**: Tốt cho web loading
4. **WebP format**: Nhỏ hơn JPEG 25-30% (nếu browser hỗ trợ)
5. **CDN**: Sử dụng CDN cho tile serving
6. **Preload**: Preload level 1 tiles

## Ví dụ hoàn chỉnh

```json
{
  "scenes": [
    {
      "id": "luxury-living-room",
      "name": "Phòng khách cao cấp",
      "panorama": "assets/images/panoramas/luxury-living-room.tiles",
      "tiled": true,
      "tileExtension": "jpg",
      "maxLevel": 4,
      "tileResolution": 512,
      "cubeResolution": 2048,
      "fallback": "assets/images/panoramas/luxury-living-room.tiles/preview.jpg",
      "hotspots": [
        {
          "type": "navigation",
          "position": { "x": 200, "y": 0, "z": -400 },
          "target": "master-bedroom",
          "title": "Đi đến phòng ngủ chính"
        },
        {
          "type": "info",
          "position": { "x": -300, "y": 100, "z": 200 },
          "title": "Sofa da Ý cao cấp",
          "description": "Bộ sofa da thật nhập khẩu từ Italy, thiết kế hiện đại với chất liệu premium."
        }
      ]
    }
  ]
}
```

Với cấu hình này, bạn sẽ có trải nghiệm 360° mượt mà với ảnh độ phân giải cao mà vẫn load nhanh!