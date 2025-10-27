<?php
include 'db.php';

$success = false;
$errorMsg = '';
$bookingId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel_booking'])) {
        // Cancel button was clicked
        $bookingId = $_POST['booking_id'] ?? 0;
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->bind_param("i", $bookingId);
        if ($stmt->execute()) {
            $cancelled = true;
        } else {
            $cancelled = false;
            $errorMsg = $stmt->error;
        }
        $stmt->close();
        $conn->close();
    } else {
        // Normal booking process
        $taxiName = $_POST['taxi_name'] ?? '';
        $from = $_POST['from'] ?? '';
        $to = $_POST['to'] ?? '';
        $date = $_POST['date'] ?? '';
        $people = (int) ($_POST['people'] ?? 0);
        $pricePerPerson = (float) ($_POST['price_per_person'] ?? 0);
        $totalPrice = (float) ($_POST['total_price'] ?? 0);

        $stmt = $conn->prepare("INSERT INTO bookings 
            (taxi_name, from_place, to_place, travel_date, people, price_per_person, total_price) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssidd", $taxiName, $from, $to, $date, $people, $pricePerPerson, $totalPrice);

        if ($stmt->execute()) {
            $success = true;
            $bookingId = $stmt->insert_id; // Save the booking ID
        } else {
            $errorMsg = $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
} else {
    echo "Invalid request!";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booking Status</title>
    <link rel="stylesheet" href="css/book_now.css">
</head>

<body>

    <?php if (isset($cancelled) && $cancelled): ?>
        <div class="booking-box">
            <h2>🚫 Booking Cancelled</h2>
            <p class="success-msg">Your booking has been cancelled successfully.</p>
            <a href="index.php" class="btn btn-home">🏠 Back to Home</a>
        </div>

    <?php elseif ($success): ?>
        <div class="booking-box">
            <h2>✅ Booking Confirmed!</h2>
            <div class="details">
                <strong>Taxi Name:</strong> <?= htmlspecialchars($taxiName) ?><br>
                <strong>From:</strong> <?= htmlspecialchars($from) ?><br>
                <strong>To:</strong> <?= htmlspecialchars($to) ?><br>
                <strong>Date:</strong> <?= htmlspecialchars(date("d-m-Y", strtotime($date))) ?><br>
                <strong>People:</strong> <?= htmlspecialchars($people) ?><br>
                <strong>Price per Person:</strong> ₹<?= htmlspecialchars($pricePerPerson) ?><br>
                <strong>Total Amount:</strong> ₹<?= htmlspecialchars($totalPrice) ?><br>
            </div>

            <form method="POST">
                <input type="hidden" name="booking_id" value="<?= $bookingId ?>">
                <button type="submit" name="cancel_booking" class="btn btn-cancel">❌ Cancel Booking</button>
                <a href="index.php" class="btn btn-home">🏠 Back to Home</a>
            </form>
        </div>

    <?php else: ?>
        <p class="error">❌ Something went wrong: <?= htmlspecialchars($errorMsg) ?></p>
        <div style="text-align:center;"><a href="index.php" class="btn btn-home">🏠 Back to Home</a></div>
    <?php endif; ?>

</body>

</html>