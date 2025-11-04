<?php
$host = "localhost";
$user = "root";     // default in XAMPP
$pass = "";         // default in XAMPP
$db   = "study_groups";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
