<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="style.css">
    <link rel="stylesheet" type="text/css" href="stylee.css">

    <title>Menu</title>
    
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<body>
    <?php
    session_start();
    ?>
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
    <section class="menu">
        <h1>Our Menu</h1>
        <?php
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "food_ordering";

        $conn = new mysqli($servername, $username, $password, $dbname);

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $sql = "SELECT * FROM food_items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            echo "<div class='food-items'>";
            while ($row = $result->fetch_assoc()) {
                echo "<div class='food-item'>";
                echo "<img src='" . $row["image"] . "' alt='" . $row["name"] . "'>";
                echo "<h2>" . $row["name"] . "</h2>";
                echo "<p>" . $row["description"] . "</p>";
                echo "<span>Price: Rs " . $row["price"] . "</span>";
                echo "<button class='btn add-to-cart' data-id='" . $row["id"] . "' onclick='addToCart(" . $row["id"] . ")'>Add to Cart</button>";
                echo "</div>";
            }
            echo "</div>";
        } else {
            echo "<p>No food items found.</p>";
        }

        $conn->close();
        ?>
    </section>
    
    <script src="script.js"></script>

</body>
</html>
