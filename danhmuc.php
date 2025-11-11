<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý Danh mục thuốc</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<script>
async function loadDanhMuc() {
  const res = await fetch("http://localhost:8088/api/get_danhmuc.php");
  const data = await res.json();
  const tbody = document.getElementById("tbody");
  tbody.innerHTML = data.data.map(dm => `
    <tr>
      <td>${dm.madm}</td>
      <td>${dm.tendm}</td>
    </tr>
  `).join('');
}

async function themDanhMuc() {
  const tendm = document.getElementById("tendm").value.trim();
  if (tendm === "") {
    alert("Vui lòng nhập tên danh mục!");
    return;
  }
  const res = await fetch("http://localhost:8088/api/post_themdanhmuc.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ tendm })
  });
  const result = await res.json();
  alert(result.message || "Đã thêm danh mục!");
  document.getElementById("tendm").value = "";
  loadDanhMuc();
}

window.onload = loadDanhMuc;
</script>
</head>
<body class="container mt-5">
  <h2 class="mb-4 text-center">📋 Quản lý Danh mục thuốc</h2>
  
  <div class="mb-3 d-flex">
    <input id="tendm" type="text" class="form-control me-2" placeholder="Nhập tên danh mục mới...">
    <button onclick="themDanhMuc()" class="btn btn-success">Thêm danh mục</button>
  </div>
  
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Mã danh mục</th>
        <th>Tên danh mục</th>
      </tr>
    </thead>
    <tbody id="tbody"></tbody>
  </table>
  <a href="index.html" class="btn btn-secondary">⬅️ Quay lại</a>
</body>
</html>
