<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJ TAXI BOOKING</title>
    <link rel="stylesheet" href="css/routes.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <section class="search-box">
        <h3> Find your taxi</h3>
        <form id="searchForm">
            <div class="form-row">
                <div class="form-group">
                    <label for="from"><i class="fas fa-map-marker-alt"></i> From:</label>
                    <input list="districts" id="from" name="from" required placeholder="Type or select district">
                </div>

                <div class="form-group">
                    <label for="to"><i class="fas fa-map-marker-alt"></i> To:</label>
                    <input list="districts" id="to" name="to" required placeholder="Type or select district">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="date"> Travel Date:</label>
                    <input type="date" id="date" required>
                </div>
            </div>

            <div class="form-group">
                <label for="hour">people:</label>
                <input type="number" id="hour" name="hour" required oninput="calculateMoney()">
                <br>

            </div>

            <div class="form-group">
                <label for="money">Money (Amount):</label>
                <input type="number" id="money" name="money" readonly required>
            </div>

            <!-- <div class="form-group">
                <label for="reg-email">Email:</label>
                <input type="email" id="reg-email" required placeholder="Your email address">
            </div> -->

            <div class="form-group">
                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" required placeholder="Your mobile number">
            </div>

            <br>
            <button type="submit" class="search-btn"><a href="./routes.php"> Book Taxi</a></button>

            <datalist id="districts">
                <option value="Ahmedabad">
                <option value="Amreli">
                <option value="Anand">
                <option value="Aravalli">
                <option value="Banaskantha">
                <option value="Bharuch">
                <option value="Bhavnagar">
                <option value="Botad">
                <option value="Chhota Udaipur">
                <option value="Dahod">
                <option value="Dang">
                <option value="Devbhoomi Dwarka">
                <option value="Gandhinagar">
                <option value="Gir Somnath">
                <option value="Jamnagar">
                <option value="Junagadh">
                <option value="Kheda">
                <option value="Kutch">
                <option value="Mahisagar">
                <option value="Mehsana">
                <option value="Morbi">
                <option value="Narmada">
                <option value="Navsari">
                <option value="Panchmahal">
                <option value="Patan">
                <option value="Porbandar">
                <option value="Rajkot">
                <option value="Sabarkantha">
                <option value="Surat">
                <option value="Surendranagar">
                <option value="Tapi">
                <option value="Vadodara">
                <option value="Valsad">
            </datalist>
        </form>
    </section>



    <script src=""></script>
    <?php include "footer.php";
    ?>

    <script>
        // JavaScript function to calculate money based on hour
        function calculateMoney() {
            var pipol = document.getElementById("hour").value; // Get the value of the hour input
            var money = pipol * 50; // Multiply by 500
            document.getElementById("money").value = money; // Set the result in the money input
        }
    </script>
</body>

</html>