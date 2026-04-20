<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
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
   
    <div class="container">
        <h1>Contact Us</h1>
        <form action="submit_contact_form.php" method="POST">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            
            <label for="message">Message:</label>
            <textarea id="message" name="message" rows="5" required></textarea>
            
            <button type="submit">Submit</button>
        </form>
    </div>
    <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d243647.30314210127!2d-74.25986786834715!3d40.69767006043215!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzU5LjYiTiA3NMKwMTUnMzcuNiJX!5e0!3m2!1sen!2sus!4v1611141671111!5m2!1sen!2sus"
                width="100%" height="300" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>


    <footer>
    <section class="contact" id="contact">
        <h2>Contact Us</h2>
        <div class="contact-details">
            <p>📍 Address: Patan, Lalitpur</p>
            <p>📞 Phone: (55) 55-37471</p>
            <p>📧 Email: lacasa@gmail.com</p>
            <p>🕒 Opening Hours: Mon-Sun, 10 AM - 10 PM</p>

        <p>&copy; 2025 La Casa Del Papel. All Rights Reserved.</p>
        <ul class="social-media">
            <li><a href="https://facebook.com" target="_blank"><i class="fab fa-facebook"></i></a></li>
            <li><a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a></li>
            <li><a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a></li>
        </ul>
    </footer>
</body>
</html>
