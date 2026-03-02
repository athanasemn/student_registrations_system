<?php
session_start();
require_once "../Models/db.php";

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $connect->prepare("DELETE FROM l4_sod_b WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $_SESSION['success'] = "User deleted!";
    } else {
        $_SESSION['error'] = "Delete failed!";
    }

    header("Location: ../Views/dashboard.php?page=users");
    exit();
}