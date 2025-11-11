<?php
include "connect.php";
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Nếu có truyền tham số sodh => lấy 1 đơn hàng
if (isset($_GET['sodh'])) {
    $sodh = intval($_GET['sodh']);
    $sql = "SELECT dh.sodh, dh.ngaytao, dh.giagia, nv.manv, nv.hoten 
            FROM donhang dh 
            JOIN nhanvien nv ON dh.manv = nv.manv 
            WHERE dh.sodh = $sodh";
} else {
    // Nếu không truyền => lấy tất cả đơn hàng
    $sql = "SELECT dh.sodh, dh.ngaytao, dh.giagia, nv.manv, nv.hoten 
            FROM donhang dh 
            JOIN nhanvien nv ON dh.manv = nv.manv 
            ORDER BY dh.sodh DESC";
}

$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode([
        "success" => true,
        "data" => $data
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Không tìm thấy đơn hàng"
    ], JSON_UNESCAPED_UNICODE);
}
?>
