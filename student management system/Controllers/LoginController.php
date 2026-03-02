<?php
session_start();
require_once "../Models/db.php";

if (!isset($_POST['login'])) {
    header("Location: ../Views/login.php");
    exit();
}

$email = trim($_POST['email']);
$password = $_POST['password'];

$stmt = $connect->prepare("SELECT * FROM l4_sod_b WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_sector'] = $user['sector'];

        header("Location: ../Views/dashboard.php");
        exit();
    }
}

$_SESSION['error'] = "Invalid email or password.";
header("Location: ../Views/login.php");
exit();
?>