<?php
session_start();
include 'db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: manage_users.php");
        exit();
    } else {
        echo "Error deleting login user: " . $conn->error;
    }
} else {
    header("Location: manage_login.php");
    exit();
}
?>