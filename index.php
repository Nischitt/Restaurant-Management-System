<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] !== 'customer') {
        // If the logged-in user is not a customer, clear the session and redirect to login page
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <header>
        <a href="index.php" class="logo"><i class='bx bxs-home'></i>La Casa Del Papel</a>
        <ul class="navlist">
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="reservation.php">Reservation</a></li>
            <li><a href="contact.php">Contact Us</a></li>
            <li><a href="about.php">About Us</a></li>
            <li><a href="cart.php"><i class="fas fa-shopping-cart"></i></a></li>
        </ul>
        <div class="login-sec">
            <?php
            if (isset($_SESSION['user'])) {
                echo '<div class="user-info">';
                echo '<i class="bx bxs-user"></i> ' . $_SESSION['user']['username'];
                echo '<form action="logout.php"  method="POST" style="display:inline;">';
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
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to La Casa Del Papel</h1>
            <p>Where every meal is made with passion and perfection. Our focus is to offer high quality foods with the fine-dining experience in a relaxed and comfortable atmosphere.</p>
            <h2>Best Dining Experience</h2>
            <p>Our menu offers freshly made and unique innovative dishes, and our service is attentive and gracious.</p>
            <div class="cta-buttons">
                <a href="menu.php" class="btn">Explore Our Menu</a>
                <a href="reservation.php" class="btn">Make a Reservation</a>
            </div>
        </div>
    </section>
    <section class="why-choose-us">
        <h2>Why Choose Us?</h2>
        <div class="reasons">
            <div class="reason">
                <i class="bx bx-gift"></i>
                <h3>Fresh Ingredients</h3>
                <p>We source the finest, locally grown ingredients for all our dishes.</p>
            </div>
            <div class="reason">
                <i class="bx bx-heart"></i>
                <h3>Love & Passion</h3>
                <p>Every meal is crafted with care and love to give you the best experience.</p>
            </div>
            <div class="reason">
                <i class="bx bx-trophy"></i>
                <h3>Exceptional Service</h3>
                <p>Our friendly staff is here to make your dining experience memorable.</p>
            </div>
        </div>
    </section>
    <footer>
        <p>&copy; 2025 La Casa Del Papel. All Rights Reserved.</p>
        <ul class="social-media">
            <li><a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a></li>
            <li><a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a></li>
        </ul>
    </footer>
    <script src="js/script.js"></script>
</body>
</html>
