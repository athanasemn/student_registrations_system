<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "student_registration_system";

$connect = new mysqli($servername, $username, $password, $dbname);

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}

$connect->set_charset("utf8");
?>