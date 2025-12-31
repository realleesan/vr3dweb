I. TỔNG QUAN DỰ ÁN

Dự án là website giới thiệu bất động sản với trải nghiệm 360° tương tác, cho phép người dùng tham quan không gian dự án trực tiếp trên trình duyệt web.

Mục tiêu chính:

Giúp khách hàng xem tổng thể dự án trực quan thay vì ảnh tĩnh

Hỗ trợ bán hàng và truyền thông với chi phí tối ưu

Dễ mở rộng thêm khu vực hoặc trang 360° sau này

Phạm vi triển khai của bên mình:

Lập trình website hiển thị và tương tác

Không dựng hình 3D

Không xử lý ảnh panorama
(Toàn bộ ảnh 360° do bên khách cung cấp)

II. TECH STACK SỬ DỤNG (TỐI ƯU NGÂN SÁCH)
1. Frontend

HTML + CSS + JavaScript thuần

Responsive: desktop / tablet / mobile

2. Hiển thị & tương tác 360°

Three.js: render không gian 360°

Panolens.js:

Load ảnh panorama

Tạo hotspot

Chuyển cảnh

Bắt sự kiện click

3. Backend

PHP

Vai trò:

Trả dữ liệu dạng JSON (scene, hotspot, map)

Chuẩn bị sẵn cho admin nếu cần mở rộng

4. Database 

MariaDB

5. Hosting

Shared hosting 

Phù hợp ngân sách thấp

Dễ deploy, dễ bảo trì

III. KIẾN TRÚC TỔNG THỂ
Trình duyệt
 ├─ JavaScript (Three.js + Panolens)
 │      ↓ fetch JSON
 └─ PHP Backend
        ↓
     MySQL (nếu dùng)


Toàn bộ xử lý 360 chạy trên trình duyệt → hiệu năng tốt

PHP không render 3D → nhẹ server, giảm chi phí

IV. KẾ HOẠCH DEMO (LÀM NHANH – ĐỦ THUYẾT PHỤC)
Mục tiêu demo

Chứng minh:

Tech hoạt động ổn định

Trải nghiệm giống web thực tế

Có thể mở rộng thêm

Nội dung demo đề xuất

1 trang web demo

2 scene panorama 360°

Xoay trái / phải

Zoom cơ bản

Hotspot chuyển cảnh

Click mũi tên → sang scene khác

Hotspot thông tin

Click → mở popup

Bản đồ tổng

Click vào vị trí → chuyển scene

Dữ liệu cấu hình

JSON (sau này có thể thay bằng DB)

Demo KHÔNG bao gồm

Dựng hình 3D

Admin hoàn chỉnh

Tối ưu SEO sâu

→ Giúp tiết kiệm thời gian và chi phí, tập trung vào trải nghiệm chính.