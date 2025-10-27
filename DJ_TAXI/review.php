<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Gujarat Bus Booking</title>
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/review.css">

</head>

<body>
    <?php include 'header.php'; ?>
    <div class="form-container">
        <h2 style="margin-left:10rem">Review</h2>
        <form action="review_check.php" method="POST">
            <label for="name">Name</label>
            <input type="text" name="name" required>

            <label for="rating_option">Rating Option</label>
            <select name="rating_option" required>
                <option value="Excellent">Excellent</option>
                <option value="Good">Good</option>
                <option value="Poor">Poor</option>
            </select>

            <label for="rating_value">Rating Value</label>
            <select name="rating_value" required>
                <option value="5">05</option>
                <option value="4">04</option>
                <option value="3">03</option>
                <option value="2">02</option>
                <option value="1">01</option>
            </select>

            <label for="message">Message</label>
            <textarea name="message" rows="4" placeholder="Write your feedback..."></textarea>

            <button type="submit">Send</button>
        </form>
    </div>
    <?php include 'footer.php'; ?>
</body>

</html>