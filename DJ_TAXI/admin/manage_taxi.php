<?php
session_start();
include 'db.php';

$sql = "SELECT * FROM taxi_data ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Admin Panel - Manage Taxis</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../admin/css/manage_taxi.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1>🚖 Manage Taxis</h1>

        <!-- <a href="../admin/add_taxi.php" class="add-btn">+ Add New Taxi</a> -->

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Taxi Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Price (₹)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($taxi = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($taxi['id']) ?></td>
                            <td><?= htmlspecialchars($taxi['name']) ?></td>
                            <td><?= htmlspecialchars($taxi['from_place']) ?></td>
                            <td><?= htmlspecialchars($taxi['to_place']) ?></td>
                            <td>₹<?= htmlspecialchars(number_format($taxi['price'], 2)) ?></td>
                            <td class="actions">
                                <a href="edit_taxi.php?id=<?= htmlspecialchars($taxi['id']) ?>" class="edit-btn">Edit</a>
                                <a href="del_taxi.php?type=taxi&id=<?= htmlspecialchars($taxi['id']) ?>"
                                    onclick="return confirm('Are you sure to delete this taxi?');"
                                    class="action-btn delete-btn">Delete</a>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">No taxis found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

        <?php include 'footer.php'; ?>
    </div>

</body>

</html>