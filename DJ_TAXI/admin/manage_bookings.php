<?php
session_start();

include 'db.php';

// Query all bookings ordered by latest first
$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Admin Panel - Manage Taxi Bookings</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../admin/css/manage_bookings.css" />
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1 style="text-align: center; margin-bottom: 25px; color: red;">🚕 Manage Taxi Bookings</h1>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Taxi Name</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Travel Date</th>
                    <th>People</th>
                    <th>Price/Person (₹)</th>
                    <th>Total Price (₹)</th>
                    <th>Booking Time</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($booking = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['id']) ?></td>
                            <td><?= htmlspecialchars($booking['taxi_name']) ?></td>
                            <td><?= htmlspecialchars($booking['from_place']) ?></td>
                            <td><?= htmlspecialchars($booking['to_place']) ?></td>
                            <td><?= htmlspecialchars(date('d-m-Y', strtotime($booking['travel_date']))) ?></td>
                            <td><?= htmlspecialchars($booking['people']) ?></td>
                            <td>₹<?= htmlspecialchars(number_format($booking['price_per_person'], 2)) ?></td>
                            <td>₹<?= htmlspecialchars(number_format($booking['total_price'], 2)) ?></td>
                            <td><?= htmlspecialchars($booking['booking_time']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;">No bookings found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

        <?php include 'footer.php'; ?>
    </div>

</body>

</html>