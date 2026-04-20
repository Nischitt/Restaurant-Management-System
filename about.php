<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us</title>
    <link rel="stylesheet" type="text/css" href="style.css">

    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        .about {
            background: url('https://wallpapers.com/images/hd/restaurant-background-sv84h1ctk850whke.jpg') no-repeat center center/cover;
            padding: 300px;
            text-align: center;
            color: black;
            max-width: 1500px;
            margin: 0 auto;
        }

        .about h1 {
            font-size: 3em;
            margin-bottom: 10px;
        }

        .about p {
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            font-size: 1.2em;
            line-height: 1.6em;
            margin: 20px 0;
            border-radius: 8px;
        }
    </style>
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
            session_start();
            if (isset($_SESSION['user'])) {
                echo '<div class="user-info">';
                echo '<i class="bx bxs-user"></i>' . $_SESSION['user']['username'];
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

    <section class="about">
        <h1>About Us</h1>
        <p>Welcome to <strong>La Casa Del Papel</strong>, where we are committed to providing the best dining experience with fresh, locally sourced ingredients and unique flavors.</p>
        <p>Our chefs craft each dish with love to ensure an unforgettable culinary journey.</p>
        <p>Whether you're here for a family dinner, a romantic date, or a casual meal, we promise to serve you with warmth and hospitality.</p>
    </section>

    <script src="js/script.js"></script>
</body>

</html>
