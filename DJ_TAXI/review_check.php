<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $rating_option = $conn->real_escape_string($_POST['rating_option']);
    $rating_value = intval($_POST['rating_value']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO reviews (name, rating_option, rating_value, message)
            VALUES ('$name', '$rating_option', '$rating_value', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Feedback submitted successfully!'); window.location.href='index.php';</script >";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>