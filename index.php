<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Đường Khô - Tìm đường tránh ngập Hà Nội</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body class="app">
<aside>
  <header>
    <h1>Đường Khô</h1>
    <p>Tìm đường tránh ngập từ dữ liệu cộng đồng</p>
  </header>
  <nav>
    <button data-tab="route" class="on">Tìm đường</button>
    <button data-tab="report">Báo ngập</button>
    <button data-tab="list">Điểm ngập (<span id="count">0</span>)</button>
  </nav>

  <section id="tab-route">
    <label>Điểm đi
      <span class="row"><input id="from" placeholder="Nhập địa chỉ hoặc bấm Chọn"><button type="button" data-pick="from">Chọn</button></span>
    </label>
    <button type="button" id="gps">Dùng vị trí của tôi</button>
    <label>Điểm đến
      <span class="row"><input id="to" placeholder="Nhập địa chỉ hoặc bấm Chọn"><button type="button" data-pick="to">Chọn</button></span>
    </label>
    <label>Phương tiện
      <select id="vehicle">
        <option value="1">Đi bộ / xe đạp (tránh mọi mức ngập)</option>
        <option value="2" selected>Xe máy (tránh ngập vừa và nặng)</option>
        <option value="3">Ô tô (chỉ tránh ngập nặng)</option>
      </select>
    </label>
    <button id="find" class="primary">Tìm đường tránh ngập</button>
    <div id="result" aria-live="polite"></div>
  </section>

  <section id="tab-report" hidden>
    <form id="reportForm">
      <p>Bấm lên bản đồ để đánh dấu chỗ đang ngập.</p>
      <p id="spot" class="notice">Chưa chọn vị trí</p>
      <input type="hidden" name="lat"><input type="hidden" name="lng">
      <label>Mức ngập
        <select name="level">
          <option value="1">Nhẹ: ngập đến mắt cá chân</option>
          <option value="2" selected>Vừa: ngập nửa bánh xe máy</option>
          <option value="3">Nặng: xe máy chết máy, không nên đi</option>
        </select>
      </label>
      <label>Mô tả <input name="description" maxlength="255" placeholder="VD: trước cổng trường, ngập 30cm"></label>
      <label>Ảnh (không bắt buộc, tối đa 3MB) <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
      <button class="primary">Gửi báo cáo</button>
    </form>
  </section>

  <section id="tab-list" hidden><div id="list"></div></section>

  <footer>Dữ liệu do người dân cung cấp, có thể chưa chính xác. Đừng đi vào chỗ nước chảy xiết hoặc không nhìn thấy mặt đường.<br><a href="admin/login.php">Quản trị</a></footer>
</aside>
<main id="map"></main>
<div id="toast" role="status"></div>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/route.js"></script>
<script src="assets/app.js"></script>
</body>
</html>
