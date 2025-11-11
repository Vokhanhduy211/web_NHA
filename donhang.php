<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý Đơn hàng</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script>
async function loadDonHang() {
  const res = await fetch("http://localhost:8088/api/get_donhang.php");
  const data = await res.json();
  const tbody = document.getElementById("tbody");
  tbody.innerHTML = data.data.map(dh => `
    <tr>
      <td>${dh.sodh}</td>
      <td>${dh.ngaytao}</td>
      <td>${dh.giagia}</td>
      <td>${dh.manv}</td>
    </tr>
  `).join('');
}
window.onload = loadDonHang;
</script>
</head>
<body class="container mt-5">
<h2 class="text-center mb-4">🧾 Quản lý Đơn hàng</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Số ĐH</th>
      <th>Ngày tạo</th>
      <th>Giá</th>
      <th>Mã nhân viên</th>
    </tr>
  </thead>
  <tbody id="tbody"></tbody>
</table>
<a href="index.html" class="btn btn-secondary">⬅️ Quay lại</a>
</body>
</html>
