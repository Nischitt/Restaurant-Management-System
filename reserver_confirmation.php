<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Order Confirmation</title>
</head>
<body>
    <header>
        <a href="index.php" class="logo"><i class='bx bxs-home'></i>La Casa Del Papel</a>
        <ul class="navlist">
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="reservation.php">Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i></a></li>
        </ul>
        <div class="login-sec">
            <?php
            session_start();
            if (isset($_SESSION['user'])) {
                echo '<div class="user-info">';
                echo '<i class="bx bxs-user"></i> ' . $_SESSION['user']['username'];
                echo '<form action="logout.php" method="POST" style="display:inline;">';
                echo '<button type="submit" name="logout">Logout</button>';
                echo '</form>';
                echo '</div>';
            } else {
                echo '<a href="login.html" class="btn">Login</a>';
                echo '<a href="signup.html" class="btn">Sign Up</a>';
            }
            ?>
        </div>
    </header>
    <<?php
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    echo "<h1>Reservation Confirmation</h1>";
    echo "<p>Your Reservation has been successfully booked!</p>";
} else {
    echo "<h1>Reservation Failed</h1>";
    echo "<p>Sorry, there was an error booking your reservation. Please try again later.</p>";
}
?>

    
    <a href="index.php">Go back to Home</a>
</body>
</html>
