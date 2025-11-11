<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "qlithuoc";
$port = 3307; 

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

mysqli_set_charset($conn, "utf8");
?>
