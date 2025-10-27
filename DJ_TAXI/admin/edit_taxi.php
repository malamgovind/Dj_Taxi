<?php
session_start();
include 'db.php';

$id = $_GET['id'] ?? '';

if (!$id || !is_numeric($id)) {
    die("Invalid request.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = "UPDATE taxi_data SET name=?, from_place=?, to_place=?, price=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "sssdi",
        $_POST['name'],
        $_POST['from_place'],
        $_POST['to_place'],
        $_POST['price'],
        $id
    );

    if ($stmt->execute()) {
        $stmt->close();
        header("Location: manage_taxi.php");
        exit();
    } else {
        echo "Error updating taxi: " . $conn->error;
    }
}

// Fetch taxi data
$stmt = $conn->prepare("SELECT * FROM taxi_data WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    die("Taxi not found.");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Taxi</title>
    <link rel="stylesheet" href="../admin/css/edit_taxi.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h2>✏️ Edit Taxi</h2>
        <form method="POST">
            <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" required>
            <input type="text" name="from_place" value="<?= htmlspecialchars($data['from_place']) ?>" required>
            <input type="text" name="to_place" value="<?= htmlspecialchars($data['to_place']) ?>" required>
            <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($data['price']) ?>" required>
            <button type="submit">Update Taxi</button>
        </form>
        <a href="manage_taxi.php">← Back to Manage Taxi</a>
    </div>

</body>

</html>