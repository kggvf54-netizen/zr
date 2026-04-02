<?php
$host = "localhost";
$user = "root";
$pass = "";
$db_name = "zr";

$conn = mysqli_connect($host, $user, $pass, $db_name);

// السطر القادم هو الأهم لحل مشكلة العربي
mysqli_set_charset($conn, "utf8mb4");

if (!$conn) {
    die("فشل الاتصال: " . mysqli_connect_error());
}
?>