<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý Nhân viên</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script>
async function loadNhanVien() {
  const res = await fetch("http://localhost:8088/api/get_nhanvien.php");
  const data = await res.json();
  const tbody = document.getElementById("tbody");
  tbody.innerHTML = data.data.map(nv => `
    <tr>
      <td>${nv.manv}</td>
      <td>${nv.hoten}</td>
      <td>${nv.gt}</td>
      <td>${nv.ns}</td>
      <td>${nv.ngayvl}</td>
    </tr>
  `).join('');
}
window.onload = loadNhanVien;
</script>
</head>
<body class="container mt-5">
<h2 class="text-center mb-4">👨‍⚕️ Quản lý Nhân viên</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Mã NV</th>
      <th>Họ tên</th>
      <th>Giới tính</th>
      <th>Ngày sinh</th>
      <th>Ngày vào làm</th>
    </tr>
  </thead>
  <tbody id="tbody"></tbody>
</table>
<a href="index.html" class="btn btn-secondary">⬅️ Quay lại</a>
</body>
</html>
