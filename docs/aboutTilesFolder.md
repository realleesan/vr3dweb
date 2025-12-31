Trả lời **đúng trọng tâm kỹ thuật**, để bạn **xem được file `.tiles` và hiểu thứ tự sắp xếp để code**.

---

## 1. File `.tiles` là gì?

Trong các dự án 360 / panorama, `.tiles` **không phải định dạng ảnh chuẩn**, mà thường là:

### Trường hợp phổ biến nhất

* **Thư mục chứa các tile ảnh nhỏ** (jpg/png)
* Được cắt từ **1 ảnh panorama lớn**
* Dùng để **load theo từng phần** (tối ưu hiệu năng)

Cấu trúc thường gặp:

```
scene1.tiles/
 ├─ level_0/
 │   ├─ tile_0_0.jpg
 │   ├─ tile_1_0.jpg
 │   └─ ...
 ├─ level_1/
 └─ level_2/
```

Hoặc:

```
scene1.tiles/
 ├─ 0_0.jpg
 ├─ 1_0.jpg
 ├─ 0_1.jpg
 └─ 1_1.jpg
```

---

## 2. Cách XEM file `.tiles`

### Cách 1 (nhanh nhất)

* Mở thư mục `.tiles`
* Xem **tên file ảnh bên trong**
* Nếu mở được bằng trình xem ảnh → chắc chắn là **image tiles**

👉 `.tiles` **chỉ là tên folder**, không phải file nhị phân đặc biệt.

---

### Cách 2: Nếu `.tiles` là 1 file duy nhất

(ít gặp, nhưng có)

Chạy:

```bash
file scene.tiles
```

Hoặc mở bằng:

* VS Code
* Notepad++

Nếu thấy:

* JSON → config
* Binary → custom format (thường do tool riêng của vendor)

---

## 3. Thứ tự sắp xếp tile trong panorama (CỰC KỲ QUAN TRỌNG)

### Quy ước gần như mặc định

Tên tile:

```
{x}_{y}.jpg
```

* `x`: cột (trái → phải)
* `y`: hàng (trên → dưới)

Ví dụ:

```
0_0.jpg  1_0.jpg  2_0.jpg
0_1.jpg  1_1.jpg  2_1.jpg
```

→ Ghép theo **row-major order**

---

## 4. Panolens / Three.js xử lý tiles thế nào?

### Panolens

❌ **KHÔNG hỗ trợ tiles gốc**

* Panolens cần **1 ảnh equirectangular**
* Không đọc `.tiles` trực tiếp

➡️ Nếu bạn dùng Panolens:

* Phải **ghép tiles → 1 ảnh pano**
* Hoặc bên khách phải xuất ảnh full

---

### Three.js (có hỗ trợ tiles – nâng cao)

Dùng:

* `THREE.ImageBitmapLoader`
* `THREE.TextureLoader`
* Custom shader / cube texture

Nhưng:

* Code phức tạp
* Không phù hợp demo nhanh
* Dễ vỡ timeline

---

## 5. Cách NHANH NHẤT để biết thứ tự tiles

### Dùng script test (JS hoặc Python)

Ví dụ JS:

```js
const tiles = [
  "0_0.jpg", "1_0.jpg", "2_0.jpg",
  "0_1.jpg", "1_1.jpg", "2_1.jpg"
];

// render grid để xem
```

Hoặc đơn giản hơn:

* Mở từng ảnh tile
* Nhìn nội dung để biết **trái / phải / trên / dưới**

---

## 6. CÂU HỎI QUAN TRỌNG BẠN PHẢI HỎI KHÁCH (BẮT BUỘC)

Bạn cần hỏi **1 câu duy nhất**:

> Bên bạn có thể xuất giúp mình ảnh panorama full (equirectangular) không?
> Hay chỉ có bộ tiles?

Vì:

* **Có ảnh full** → làm nhanh, rẻ
* **Chỉ có tiles** → phát sinh kỹ thuật, phải báo lại

---

## 7. Kết luận ngắn gọn

* `.tiles` thường là **folder chứa ảnh tile**
* Thứ tự: `x_y` → trái sang phải, trên xuống dưới
* Panolens **không đọc tiles**
* Demo nhanh → **yêu cầu ảnh panorama full**

Nếu bạn muốn:

* Tôi viết **script ghép tiles → panorama**
* Hoặc giúp bạn **đánh giá tiles này có dùng được không**

Chỉ cần nói: **tiles này định dùng cho Panolens hay Three.js thuần**.
