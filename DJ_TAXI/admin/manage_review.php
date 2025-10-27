<?php
session_start();

include 'db.php';

$sql = "SELECT * FROM reviews ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Admin Panel - Manage Reviews</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../admin/css/manage_review.css">
</head>

<body>

  <?php include 'header.php'; ?>
  <div class="container">
    <h1 style="text-align: center; margin-bottom: 25px; color: #d9534f;">⭐ Manage Reviews</h1>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Rating Option</th>
          <th>Rating Value</th>
          <th>Message</th>
          <th>Created At</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['id']) ?></td>
              <td><?= htmlspecialchars($row['name']) ?></td>
              <td><?= htmlspecialchars($row['rating_option']) ?></td>
              <td><?= htmlspecialchars($row['rating_value']) ?></td>
              <td class="message-cell"><?= nl2br(htmlspecialchars($row['message'])) ?></td>
              <td><?= htmlspecialchars($row['created_at']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="6" style="text-align:center;">No reviews submitted yet.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

    <?php include 'footer.php'; ?>
  </div>

</body>

</html>