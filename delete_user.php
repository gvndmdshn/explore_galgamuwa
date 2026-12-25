<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);
    
    // Admin pawa delete wena ekama nawathanawa
    $check = mysqli_query($conn, "SELECT role FROM users WHERE id = $user_id");
    $row = mysqli_fetch_assoc($check);
    
    if ($row && $row['role'] !== 'admin') {
        mysqli_query($conn, "DELETE FROM users WHERE id = $user_id");
        header("Location: manage_users.php?msg=deleted");
        exit();
    }
}

header("Location: manage_users.php");
exit();
?>