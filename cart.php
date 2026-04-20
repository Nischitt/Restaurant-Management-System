<?php
session_start();

function display_cart()
{
    if (empty($_SESSION['cart'])) {
        echo '<p>Your cart is empty.</p>';
        return;
    }

    echo '<h1>Your Cart</h1>';
    echo '<table>';
    echo '<tr><th>Item</th><th>Image</th><th>Quantity</th><th>Price</th><th>Total</th><th>Action</th></tr>';

    $total_cost = 0;
    foreach ($_SESSION['cart'] as $item) {
        $name = $item['name'];
        $image = $item['image']; 
        $quantity = $item['quantity'];
        $price = $item['price'];
        $total = $price * $quantity;

        echo "<tr>
                <td>$name</td>
                <td><img src='$image' alt='$name' style='width: 50px; height: 50px;'></td>
                <td>$quantity</td>
                <td>Rs $price</td>
                <td>Rs $total</td>
                <td>
                    <form action='remove_from_cart.php' method='POST'>
                        <input type='hidden' name='item_id' value='{$item['id']}'>
                        <button type='submit' name='remove_from_cart' class='btn btn-remove'>Remove</button>
                    </form>
                </td>
            </tr>";

        $total_cost += $total;
    }

    echo "<tr><td colspan='4'>Total Cost</td><td colspan='2'>Rs $total_cost</td></tr>";
    echo '</table>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="stylesheet" type="text/css" href="style.css">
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
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }
        header {
            background-color: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 20px;
            text-decoration: none;
            color: white;
        }
        .navlist {
            list-style: none;
            display: flex;
        }
        .navlist li {
            margin-left: 15px;
        }
        .navlist a {
            color: white;
            text-decoration: none;
            font-size: 16px;
        }
        .cart {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            color: white;
            background-color: #333;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        .btn:hover {
            background-color: #333;
        }
        .btn-remove {
            background-color: red;
        }
        .btn-remove:hover {
            background-color: darkred;
        }
        .cart-footer {
            margin-top: 20px;
            text-align: right;
        }
    </style>
</head>
<body>

    <section class="cart">
        <?php display_cart(); ?>
        <div class="cart-footer">
            <a href="checkout.php" class="btn">Proceed to Checkout</a>
        </div>
    </section>
</body>
</html>
