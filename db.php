<?php
$host = "localhost";
$user = "root";
$pass = "moha1234";
$db   = "hotel_booking";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database connection failed");
}
?>
