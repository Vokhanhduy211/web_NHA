<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include "connect.php";

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "error" => "Không đọc được dữ liệu JSON",
        "raw" => $raw
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$required = ['tensp','giaban','giamgia','hinhsp','congdung','xuatxu','cachdung','madm','madv'];
foreach ($required as $key) {
    if (!isset($data[$key])) {
        echo json_encode([
            "success" => false,
            "error" => "Thiếu thông tin: $key"
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

$tensp = $data['tensp'];
$giaban = $data['giaban'];
$giamgia = $data['giamgia'];
$hinhsp = $data['hinhsp'];
$congdung = $data['congdung'];
$xuatxu = $data['xuatxu'];
$cachdung = $data['cachdung'];
$madm = $data['madm'];
$madv = $data['madv'];

$sql = "INSERT INTO sanpham (tensp, giaban, giamgia, hinhsp, congdung, xuatxu, cachdung, madm, madv)
        VALUES ('$tensp','$giaban','$giamgia','$hinhsp','$congdung','$xuatxu','$cachdung','$madm','$madv')";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Thêm sản phẩm thành công"], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode(["success" => false, "error" => $conn->error], JSON_UNESCAPED_UNICODE);
}

$conn->close();

?>
