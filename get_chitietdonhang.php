<?php
include "connect.php";
header("Content-Type: application/json; charset=UTF-8");

if (!isset($_GET['sodh'])) {
    echo json_encode(["success" => false, "error" => "Thiếu số đơn hàng"]);
    exit;
}

$sodh = intval($_GET['sodh']);
$sql = "SELECT c.*, s.tensp, s.giaban 
        FROM chitietdh c 
        JOIN sanpham s ON c.masp = s.masp 
        WHERE c.sodh = $sodh";

$result = $conn->query($sql);
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>
