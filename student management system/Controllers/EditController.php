<?php
session_start();
require_once "../Models/db.php";

if (!isset($_SESSION['user_id']) || !isset($_GET['id']) || !isset($_POST['update'])) {
    header("Location: ../Views/dashboard.php");
    exit();
}

$id = (int) $_GET['id'];
$name = trim($_POST['name']);
$email = trim($_POST['email']);
$sector = strtolower(trim($_POST['sector']));
$password = $_POST['password'] ?? '';

$allowed_sectors = ["mmp", "nit", "sod"];

if (!in_array($sector, $allowed_sectors)) {
    $_SESSION['error'] = "Invalid sector.";
    header("Location: ../Views/dashboard.php?page=edit&id=$id");
    exit();
}

// Check if email exists for another user
$stmt = $connect->prepare("SELECT id FROM L4_SOD_B WHERE email = ? AND id != ?");
$stmt->bind_param("si", $email, $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Email already exists.";
    header("Location: ../Views/dashboard.php?page=edit&id=$id");
    exit();
}
$stmt->close();

// Update user
if (!empty($password)) {
    // Update with new password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $connect->prepare("UPDATE l4_sod_b SET username = ?, email = ?, sector = ?, password = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $name, $email, $sector, $hashed_password, $id);
} else {
    // Update without password
    $stmt = $connect->prepare("UPDATE l4_sod_b SET username = ?, email = ?, sector = ? WHERE id = ?");
    $stmt->bind_param("sssi", $name, $email, $sector, $id);
}

if ($stmt->execute()) {
    $_SESSION['success'] = "User updated successfully.";
    header("Location: ../Views/dashboard.php?page=users");
} else {
    $_SESSION['error'] = "Update failed.";
    header("Location: ../Views/dashboard.php?page=edit&id=$id");
}

$stmt->close();
$connect->close();
exit();
?>