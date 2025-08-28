<?php
define('BASE_URL', '/smart-school-locker-booking-registration');

$host = "localhost";
$user = "root";
$pass = "";
$db   = "smart school locker booking system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>