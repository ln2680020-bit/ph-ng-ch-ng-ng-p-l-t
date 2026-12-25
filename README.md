# Đường Khô - Web tìm đường tránh ngập theo dữ liệu cộng đồng

## Chạy bằng XAMPP + VS Code
1. Giải nén, chép thư mục `ngaplut` vào `C:\xampp\htdocs\` (kết quả: `C:\xampp\htdocs\ngaplut\index.php`).
2. Mở XAMPP Control Panel, bấm Start cho **Apache** và **MySQL**.
3. Vào http://localhost/phpmyadmin, chọn tab **Import**, chọn file `database.sql`, bấm **Import/Go**.
4. Mở VS Code, chọn File > Open Folder > `C:\xampp\htdocs\ngaplut`.
5. Mở http://localhost/ngaplut (không dùng Live Server vì Live Server không chạy PHP).

Trang quản trị: http://localhost/ngaplut/admin/login.php - tài khoản `admin`, mật khẩu `admin123` (đổi ngay sau khi vào).

Cần có Internet: bản đồ (OpenStreetMap), tìm địa chỉ (Nominatim), chỉ đường (máy chủ demo OSRM).

## Chức năng
- Người dân báo điểm ngập (vị trí, mức độ, mô tả, ảnh).
- Cộng đồng xác nhận "Còn ngập" hoặc "Đã rút"; báo cáo tự hết hạn sau 6 giờ.
- Bản đồ tự cập nhật 15 giây một lần.
- Tìm đường tránh ngập theo phương tiện.
- Quản trị: ẩn, khôi phục báo cáo, thống kê, đổi mật khẩu.

## Cách tìm đường
1. Lấy tuyến nhanh nhất và các tuyến thay thế từ OSRM.
2. Tính khoảng cách từ mỗi điểm ngập đến từng đoạn đường (bán kính 60 / 90 / 130 m theo mức).
3. Nếu còn đi qua chỗ ngập, thử các điểm vòng lệch 300 m và 600 m, chọn tuyến ít ngập nhất rồi đến nhanh nhất.

## Giới hạn (nên ghi trong báo cáo)
- Đây là thuật toán gần đúng, không đảm bảo luôn tìm được đường tránh hết.
- OSRM demo tính đường cho ô tô: không xét ngõ nhỏ dành cho xe máy, không tính kẹt xe; chỉ dùng để học và demo.
- Chống gửi rác chỉ ở mức cơ bản (theo IP và trình duyệt).
- Dữ liệu mẫu chỉ để demo, không phải tình trạng ngập thật.

## Cấu trúc
    index.php          Giao diện chính
    config.php         Cấu hình CSDL
    database.sql       Tạo CSDL và dữ liệu mẫu
    api/               reports.php (xem, gửi), vote.php (xác nhận)
    admin/             Đăng nhập và quản lý
    assets/            app.js, route.js (thuật toán), style.css
    includes/db.php    Kết nối CSDL, hàm dùng chung
    uploads/           Ảnh người dùng gửi

## Lỗi thường gặp
- "Lỗi cơ sở dữ liệu": chưa Start MySQL hoặc chưa Import; nếu MySQL đổi cổng thì sửa `DB_PORT` trong `config.php`.
- Hết điểm ngập mẫu (quá 6 giờ): vào quản trị, bấm "Nạp lại dữ liệu mẫu".
- Không định vị được: mở bằng `localhost`, không mở bằng địa chỉ IP, và cho phép quyền vị trí.
