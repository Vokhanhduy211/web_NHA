<?php
include "connect.php";
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Đọc JSON body
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Debug (kiểm tra có dữ liệu không)
// echo $raw; exit;

if (!$data || !isset($data['ngaytao']) || !isset($data['giagia']) || !isset($data['manv'])) {
    echo json_encode(["success" => false, "error" => "Thiếu thông tin đơn hàng"]);
    exit;
}

$ngaytao = $conn->real_escape_string($data['ngaytao']);
$giagia = floatval($data['giagia']);
$manv = intval($data['manv']);

$sql = "INSERT INTO donhang (ngaytao, giagia, manv) VALUES ('$ngaytao', $giagia, $manv)";

if ($conn->query($sql)) {
    echo json_encode([
        "success" => true,
        "message" => "Tạo đơn hàng thành công",
        "sodh" => $conn->insert_id
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Lỗi khi thêm đơn hàng: " . $conn->error
    ], JSON_UNESCAPED_UNICODE);
}
?>
