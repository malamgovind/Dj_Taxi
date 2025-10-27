<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DJ TAXI BOOKING</title>
    <link rel="stylesheet" href="./css/home.css">
    <link rel="stylesheet" href="./css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <?php include 'header.php'; ?>


    <div class="container">
        <section class="hero">
            <h2>Book taxi in all gujarat</h2>
            <p>safe and facilities travel</p>
            <p class="district-count"> covered all placess</p>
        </section>

        <section class="search-box">
            <h3> Find your taxi</h3>
            <form id="searchForm" action="result.php" method="GET">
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
                        <label for="date">Travel Date:</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                </div>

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

                <button type="submit" class="search-btn">Search Taxis</button>
            </form>

        </section>



        <script src=""></script>

        <?php include "footer.php"; ?>
</body>

</html>