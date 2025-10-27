<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db.php';

$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if (!$type || !$id || !is_numeric($id)) {
    die("Invalid delete request.");
}

echo "Type: $type<br>";
echo "ID: $id<br>";

if ($type === 'taxi') {
    $stmt = $conn->prepare("DELETE FROM taxi_data WHERE id = ?");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Deleted successfully!";
        $stmt->close();
        header("Location: manage_taxi.php");
        exit();
    } else {
        echo "Execute failed: " . $stmt->error;
    }
} else {
    die("Invalid type.");
}
