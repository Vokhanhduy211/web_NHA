<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Quản lý Sản phẩm</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center mb-4">💊 Quản lý Sản phẩm</h2>

  <!-- Form thêm sản phẩm -->
  <div class="card mb-4">
    <div class="card-header bg-primary text-white">
      ➕ Thêm sản phẩm mới
    </div>
    <div class="card-body">
      <form id="addForm">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control" id="tensp" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Giá bán</label>
            <input type="number" class="form-control" id="giaban" required>
          </div>
          <div class="col-md-2">
            <label class="form-label">Giảm giá</label>
            <input type="number" class="form-control" id="giamgia" value="0">
          </div>
          <div class="col-md-4">
            <label class="form-label">Hình ảnh</label>
            <input type="text" class="form-control" id="hinhsp" placeholder="ví dụ: thuoc.jpg">
          </div>
        </div>

        <div class="row g-3 mt-2">
          <div class="col-md-4">
            <label class="form-label">Công dụng</label>
            <input type="text" class="form-control" id="congdung">
          </div>
          <div class="col-md-3">
            <label class="form-label">Xuất xứ</label>
            <input type="text" class="form-control" id="xuatxu">
          </div>
          <div class="col-md-3">
            <label class="form-label">Cách dùng</label>
            <input type="text" class="form-control" id="cachdung">
          </div>
          <div class="col-md-1">
            <label class="form-label">Mã DM</label>
            <input type="number" class="form-control" id="madm" required>
          </div>
          <div class="col-md-1">
            <label class="form-label">Mã DV</label>
            <input type="number" class="form-control" id="madv" required>
          </div>
        </div>

        <button type="submit" class="btn btn-success mt-3">💾 Lưu sản phẩm</button>
      </form>
      <div id="result" class="mt-3"></div>
    </div>
  </div>

  <!-- Bảng danh sách sản phẩm -->
  <table class="table table-bordered table-striped text-center">
    <thead class="table-dark">
      <tr>
        <th>Mã SP</th>
        <th>Tên SP</th>
        <th>Giá bán</th>
        <th>Xuất xứ</th>
        <th>Công dụng</th>
      </tr>
    </thead>
    <tbody id="productTable"></tbody>
  </table>

  <a href="index.html" class="btn btn-secondary">⬅️ Quay lại</a>
</div>

<script>
  // 🧠 1. Hiển thị danh sách sản phẩm
  function loadProducts() {
    fetch("http://localhost:8088/api/get_sanpham.php")
      .then(res => res.json())
      .then(data => {
        const tbody = document.getElementById("productTable");
        tbody.innerHTML = "";
        if (data.length === 0) {
          tbody.innerHTML = '<tr><td colspan="5">Không có sản phẩm nào.</td></tr>';
        } else {
          data.forEach(sp => {
            tbody.innerHTML += `
              <tr>
                <td>${sp.masp}</td>
                <td>${sp.tensp}</td>
                <td>${sp.giaban}</td>
                <td>${sp.xuatxu}</td>
                <td>${sp.congdung}</td>
              </tr>`;
          });
        }
      })
      .catch(err => console.error("Lỗi tải dữ liệu:", err));
  }

  // 🧠 2. Gửi form thêm sản phẩm
  document.getElementById("addForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const data = {
      tensp: document.getElementById("tensp").value,
      giaban: document.getElementById("giaban").value,
      giamgia: document.getElementById("giamgia").value,
      hinhsp: document.getElementById("hinhsp").value,
      congdung: document.getElementById("congdung").value,
      xuatxu: document.getElementById("xuatxu").value,
      cachdung: document.getElementById("cachdung").value,
      madm: document.getElementById("madm").value,
      madv: document.getElementById("madv").value
    };

    fetch("http://localhost:8088/api/post_themsanpham.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(response => {
      const result = document.getElementById("result");
      if (response.success) {
        result.innerHTML = `<div class='alert alert-success'>✅ ${response.message}</div>`;
        document.getElementById("addForm").reset();
        loadProducts(); // load lại bảng sau khi thêm
      } else {
        result.innerHTML = `<div class='alert alert-danger'>❌ ${response.error}</div>`;
      }
    })
    .catch(error => {
      document.getElementById("result").innerHTML =
        `<div class='alert alert-danger'>Lỗi kết nối: ${error}</div>`;
    });
  });

  // 🧠 3. Tải sản phẩm khi vào trang
  loadProducts();
</script>
</body>
</html>
