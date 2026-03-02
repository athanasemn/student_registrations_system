<?php
session_start();
require_once "../Models/db.php";

if (!isset($_POST["register"])) {
    header("Location: ../Views/register.php");
    exit();
}

$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$sector = strtolower(trim($_POST["sector"]));
$password = $_POST["password"];
$confirm_password = $_POST["confirm_password"];

$allowed_sectors = ["mmp", "nit", "sod"];

if (!in_array($sector, $allowed_sectors)) {
    $_SESSION['error'] = "Invalid sector selected.";
    header("Location: ../Views/register.php");
    exit();
}

if ($password !== $confirm_password || strlen($password) < 6) {
    $_SESSION['error'] = "Password must match and be at least 6 characters.";
    header("Location: ../Views/register.php");
    exit();
}

$stmt = $connect->prepare("SELECT id FROM l4_sod_b WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Email already exists.";
    header("Location: ../Views/register.php");
    exit();
}
$stmt->close();

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $connect->prepare("INSERT INTO l4_sod_b (username, email, sector, password) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $email, $sector, $hashed_password);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful! Please login.";
    header("Location: ../Views/login.php");
} else {
    $_SESSION['error'] = "Registration failed.";
    header("Location: ../Views/register.php");
}

$stmt->close();
$connect->close();
exit();
?>