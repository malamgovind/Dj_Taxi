<?php
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJ Taxi Booking</title>
    <link rel="stylesheet" href="./css/peckej.css">

    <script>
        // JavaScript function to calculate money based on hour
        function calculateMoney() {
            var hour = document.getElementById("hour").value; // Get the value of the hour input
            var money = hour * 500; // Multiply by 500
            document.getElementById("money").value = money; // Set the result in the money input
        }
    </script>
</head>

<body>
    <header>
        <div class="logo">
            <h1>DJ Taxi Booking</h1>
        </div>
        <nav>
            <a href="./index.php">HOME</a>
            <a href="./peckej.php" class="active">PECKEJ</a>
            <a href="./login.php">LOGIN</a>
            <a href="./register.php">REGISTER</a>
        </nav>
    </header>

    <div>
        <section class="search-box">
            <h3>Find your taxi</h3>
            <form id="searchForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="fullname">Full Name:</label>
                        <input type="text" id="fullname" required>
                    </div>

                    <div class="form-group">
                        <label for="phonenumber">Phone Number:</label>
                        <input type="tel" name="phone" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="date">Travel Date:</label>
                            <input type="date" id="date" required>
                        </div>

                        <div class="form-group">
                            <label for="from">From:</label>
                            <input type="text" name="from" required>
                        </div>

                        <div class="form-group">
                            <label for="hour">Hour:</label>
                            <input type="number" id="hour" name="hour" required oninput="calculateMoney()">
                            <br>

                        </div>

                        <div class="form-group">
                            <label for="money">Money (Amount):</label>
                            <input type="number" id="money" name="money" readonly required>
                        </div>
                        <br>

                        <button type="submit" class="search-btn">Book peckej</button>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <?php include "footer.php"; ?>
</body>

</html>
