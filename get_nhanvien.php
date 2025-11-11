<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include "connect.php";

$sql = "SELECT * FROM nhanvien";
$result = $conn->query($sql);

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode(["success" => true, "data" => $data], JSON_UNESCAPED_UNICODE);
$conn->close();
?>
