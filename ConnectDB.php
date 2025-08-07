<?php
$servername = "localhost";
$username = "root";
$password = "";
$DBname = "mydb10";

$conn = mysqli_connect($servername, $username, $password, $DBname);

// ตั้งค่ารองรับภาษาไทย
mysqli_set_charset($conn, "utf8");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// echo "Connected successfully"; // เปิดเฉพาะตอนทดสอบ
?>
