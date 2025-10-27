<?php
session_start();

include 'db.php';

// Query all login users ordered by latest first
$sql = "SELECT * FROM users ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Admin Panel - Manage Login Users</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="../admin/css/manage_users.css" />
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1 style="margin-right: 22rem;">🔐 Manage Login Users</h1>
        <!-- <a href="../admin/add_login.php" class="add-btn">+ Add New Login User</a> -->

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <!-- It's unsafe to show password, so don't display password column -->
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($login = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($login['id']) ?></td>
                            <td><?= htmlspecialchars($login['email']) ?></td>
                            <td>
                                <div class="actions">
                                    <a href="edit_users.php?id=<?= htmlspecialchars($login['id']) ?>"
                                        class="action-btn edit-btn">Edit</a>
                                    <a href="del_users.php?id=<?= htmlspecialchars($login['id']) ?>"
                                        class="action-btn delete-btn"
                                        onclick="return confirm('Are you sure to delete this user?');">Delete</a>
                                </div>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align:center;">No login users found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

        <?php include 'footer.php'; ?>
    </div>

</body>

</html>