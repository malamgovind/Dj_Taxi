<?php
session_start();
include 'db.php';
if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Ideally, hash password before saving:
    // $password_hashed = password_hash($password, PASSWORD_DEFAULT);
    // But if you want plain text (not recommended), save as is.

    $stmt = $conn->prepare("UPDATE users SET email=?, password=? WHERE id=?");
    $stmt->bind_param("ssi", $email, $password, $id);

    if ($stmt->execute()) {
        header("Location: manage_users.php");
        exit();
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

$sql = "SELECT * FROM users WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("User not found.");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Admin Panel - Edit Login</title>
    <link rel="stylesheet" href="../admin/css/edit_users.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <h2>✏️ Edit Login User</h2>
        <?php if (isset($error))
            echo "<p style='color:red;'>$error</p>"; ?>
        <form method="POST">
            <label>Email:</label>
            <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>" required>

            <label>Password:</label>
            <input type="text" name="password" value="<?= htmlspecialchars($data['password']) ?>" required>

            <button type="submit">Update User</button>
        </form>
        <a href="manage_users.php">← Back</a>
    </div>
</body>

</html>