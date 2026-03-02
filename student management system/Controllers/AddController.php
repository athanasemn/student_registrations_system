<?php
session_start();
require_once "../Models/db.php";

if (isset($_POST['add'])) {

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $sector = trim($_POST['sector']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $check = $connect->prepare("SELECT id FROM l4_sod_b WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "Email already exists!";
        header("Location: ../Views/dashboard.php?page=add");
        exit();
    }

    // Insert user
    $stmt = $connect->prepare("INSERT INTO l4_sod_b (username, email, sector, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $sector, $password);

    if ($stmt->execute()) {
        $_SESSION['success'] = "User added successfully!";
        header("Location: ../Views/dashboard.php?page=users");
    } else {
        $_SESSION['error'] = "Something went wrong!";
        header("Location: ../Views/dashboard.php?page=add");
    }

    exit();
}
?>