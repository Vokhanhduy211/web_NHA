<?php
include "connect.php";
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

// Đọc dữ liệu JSON gửi lên
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Kiểm tra dữ liệu
if (!$data || !isset($data['tendm'])) {
    echo json_encode(["success" => false, "error" => "Thiếu thông tin danh mục"]);
    exit;
}

$tendm = $conn->real_escape_string($data['tendm']);

// Câu lệnh SQL thêm mới
$sql = "INSERT INTO danhmuc (tendm) VALUES ('$tendm')";

if ($conn->query($sql)) {
    echo json_encode([
        "success" => true,
        "message" => "Thêm danh mục thành công",
        "madm" => $conn->insert_id
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "success" => false,
        "error" => "Lỗi khi thêm danh mục: " . $conn->error
    ], JSON_UNESCAPED_UNICODE);
}
?>
