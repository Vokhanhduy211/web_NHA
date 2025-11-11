<?php
include "connect.php";
header("Content-Type: application/json; charset=UTF-8");

$input = file_get_contents("php://input");
$data = json_decode($input, true);

if (!$data || !isset($data['masp'])) {
    echo json_encode(["success" => false, "error" => "Thiếu mã sản phẩm"]);
    exit;
}

$masp = intval($data['masp']);

// Xóa các chi tiết đơn hàng liên quan
$conn->query("DELETE FROM chitietdh WHERE masp = $masp");

// Xóa sản phẩm
$sql = "DELETE FROM sanpham WHERE masp = $masp";
if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true, "message" => "Xóa sản phẩm và các chi tiết liên quan thành công"]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}
?>
