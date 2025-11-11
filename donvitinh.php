<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý Đơn vị tính</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script>
async function loadDonVi() {
  const res = await fetch("http://localhost:8088/api/get_donvitinh.php");
  const data = await res.json();
  const tbody = document.getElementById("tbody");
  tbody.innerHTML = data.data.map(dv => `
    <tr>
      <td>${dv.madv}</td>
      <td>${dv.tendv}</td>
    </tr>
  `).join('');
}
window.onload = loadDonVi;
</script>
</head>
<body class="container mt-5">
<h2 class="text-center mb-4">⚖️ Quản lý Đơn vị tính</h2>
<table class="table table-bordered table-striped">
  <thead class="table-dark">
    <tr>
      <th>Mã đơn vị</th>
      <th>Tên đơn vị</th>
    </tr>
  </thead>
  <tbody id="tbody"></tbody>
</table>
<a href="index.html" class="btn btn-secondary">⬅️ Quay lại</a>
</body>
</html>
