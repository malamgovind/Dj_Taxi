<?php
?>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DJ Taxi Booking</title>
  <link rel="stylesheet" href="./css/login.css">
  <link rel="stylesheet" href="css/footer.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
  <?php include 'header.php'; ?>

  <div class="container">
    <div class="auth-box">
      <div class="auth-header">
        <h2>Login to Your Account</h2>
        <p>Please enter your email and password</p>
      </div>

      <form id="loginForm" action="login_check.php" method="POST">
        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" id="email" name="email" required placeholder="Your email address">
        </div>

        <div class="form-group">
          <label for="password">Password:</label>
          <input type="password" id="password" name="password" required placeholder="Your password">
        </div>

        <button type="submit">Login</button>
      </form>


    </div>
  </div>

  <?php include "footer.php";
  ?>
  <script src=""></script>
</body>

</html>