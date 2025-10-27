<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../admin/css/dashboard.css">
</head>

<body>

    <?php include 'header.php'; ?>

    <div class="container">
        <h1>Welcome, admin🧑‍💻</h1>

        <h3>Dashboard</h3>
        <ul class="dashboard-grid">
            <li><a href="manage_users.php">👤 Manage Users</a></li>
            <li><a href="manage_taxi.php">🚕 Manage Taxi</a></li>
            <li><a href="manage_bookings.php">📑 Manage Bookings</a></li>
            <li><a href="manage_review.php">💬 Manage Review</a></li>
        </ul>

        <a class="logout-link" href="logout.php">🚪 Logout</a>
        <?php include 'footer.php'; ?>
    </div>


</body>

</html>