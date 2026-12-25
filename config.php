<?php
// Cấu hình mặc định của XAMPP: user root, không mật khẩu
const DB_HOST = '127.0.0.1';
const DB_PORT = 3306;          // đổi nếu MySQL trong XAMPP chạy cổng khác (vd 3307)
const DB_NAME = 'ngaplut';
const DB_USER = 'root';
const DB_PASS = '';

const REPORT_TTL_HOURS = 6;    // báo cáo hết hiệu lực sau số giờ này (được gia hạn khi có người xác nhận)
const CLEAR_VOTES_TO_HIDE = 3; // số lượt "đã rút" (nhiều hơn lượt "còn ngập") để ẩn điểm ngập
const MAX_REPORTS_PER_10_MIN = 5;
const MAX_UPLOAD_BYTES = 3 * 1024 * 1024;

date_default_timezone_set('Asia/Ho_Chi_Minh');
