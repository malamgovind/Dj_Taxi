<?php
include 'db.php';

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';

if (empty($from) || empty($to) || empty($date)) {
    echo "<h3>Please fill all fields (From, To, Date)</h3>";
    exit;
}

$sql = "SELECT * FROM taxi_data WHERE from_place = ? AND to_place = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $from, $to);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Taxi Search Results</title>
    <link rel="stylesheet" href="css/result.css">
</head>

<body>

    <h2>Available Taxis from <?= htmlspecialchars($from) ?> to <?= htmlspecialchars($to) ?> on
        <?= htmlspecialchars($date) ?></h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Taxi Name</th>
                <th>From</th>
                <th>To</th>
                <th>Date</th>
                <th>Price/Person</th>
                <th>People</th>
                <th>Total Price</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()):
                $taxiId = $row['id'];
                $taxiPrice = $row['price'];
                ?>
                <tr>
                    <form method="POST" action="book_now.php" onsubmit="return syncBookingData(this)">
                        <td>
                            <?= htmlspecialchars($row['name']) ?>
                            <input type="hidden" name="taxi_name" value="<?= htmlspecialchars($row['name']) ?>">
                        </td>
                        <td>
                            <?= htmlspecialchars($row['from_place']) ?>
                            <input type="hidden" name="from" value="<?= htmlspecialchars($row['from_place']) ?>">
                        </td>
                        <td>
                            <?= htmlspecialchars($row['to_place']) ?>
                            <input type="hidden" name="to" value="<?= htmlspecialchars($row['to_place']) ?>">
                        </td>
                        <td>
                            <?= htmlspecialchars(date("d-m-Y", strtotime($date))) ?>
                            <input type="hidden" name="date" value="<?= htmlspecialchars($date) ?>">
                        </td>
                        <td>
                            ₹<?= $taxiPrice ?>
                            <input type="hidden" name="price_per_person" value="<?= $taxiPrice ?>">
                        </td>
                        <td>
                            <input type="number" name="people" value="1" min="1" onchange="updateTotal(this, <?= $taxiPrice ?>)"
                                required>
                        </td>
                        <td>
                            ₹<span class="total-price"><?= $taxiPrice ?></span>
                            <input type="hidden" name="total_price" value="<?= $taxiPrice ?>">
                        </td>
                        <td>
                            <button type="submit" class="book-btn">Book Now</button>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align: center; color: red;">😔 No taxis found for this route on <?= htmlspecialchars($date) ?>.</p>
    <?php endif; ?>

    <div class="back-button">
        <a href="index.php">🔙 Back to Search</a>
    </div>

    <script>
        function updateTotal(input, pricePerPerson) {
            const form = input.closest('form');
            const total = input.value * pricePerPerson;
            form.querySelector('.total-price').innerText = total.toFixed(2);
            form.querySelector('input[name="total_price"]').value = total.toFixed(2);
        }

        function syncBookingData(form) {
            const peopleInput = form.querySelector('input[name="people"]');
            const pricePerPerson = parseFloat(form.querySelector('input[name="price_per_person"]').value);
            const total = peopleInput.value * pricePerPerson;
            form.querySelector('input[name="total_price"]').value = total.toFixed(2);
            return true;
        }
    </script>

    <?php
    $stmt->close();
    $conn->close();
    ?>

</body>

</html>