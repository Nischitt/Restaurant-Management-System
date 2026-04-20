<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Food Ordering System</title>
    <link rel="stylesheet" type="text/css" href="admin.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <a href="admin_dashboard.php" class="logo"><i class='bx bxs-cog'></i>Admin Panel</a>
        <ul class="navlist">
            <li><a href="food_list.php">Manage Food Items</a></li>
            <li><a href="admin_orders.php">Manage Orders</a></li>
            <li><a href="admin_reserve.php">Manage Reservations</a></li>
            <li><a href="admin_messages.php">Manage Messages</a></li>
            <li><a href="admin_users.php">Manage Users</a></li>
        </ul>
        <div class="admin-sec">
            <?php session_start(); 
            if (isset($_SESSION['admin'])) {
                echo '<div class="admin-info">';
                echo '<i class="bx bxs-user"></i> ' . $_SESSION['admin']['username'];
                echo '<form action="adlogout.php" method="POST" style="display:inline;">';
                echo '<button type="submit" name="admin_logout">Logout</button>';
                echo '</form>';
                echo '</div>';
            }    else {
                echo '<a href="adminlogin.html" class="btn">Login</a>';
                echo '<a href="adminsignup.html" class="btn">Sign Up</a>';
            }
            ?>
        </div>
    </header>

    <?php
    // Database connection
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "food_ordering";
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Handle order status update
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
        $order_id = (int)$_POST['order_id'];
        $status = isset($_POST['status']) ? trim($_POST['status']) : '';
        if (!empty($status)) {
            $sql = "UPDATE orders SET status = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $status, $order_id);
            if ($stmt->execute()) {
                echo "Order status updated successfully.";
            } else {
                echo "Error updating order status: " . $stmt->error;
            }
        } else {
            echo "Error: Status field is required.";
        }
    }

    // Fetch orders and food items
    $orders_sql = "SELECT orders.*, order_items.food_item_id FROM orders INNER JOIN order_items ON orders.id = order_items.order_id";
    $orders_result = $conn->query($orders_sql);

    // Fetch food items
    $food_items_sql = "SELECT * FROM food_items";
    $food_items_result = $conn->query($food_items_sql);

    // Close connection
    $conn->close();
    ?>

    <div class="container">
        <h3>Orders</h3>
        <table class="table">
            <tr>
                <th>User ID</th>
                <th>Food id</th>
                <th>Name</th>
                <th>Number</th>
                <th>Adress</th>
                <th>View</th>
            </tr>
            <?php while($order = $orders_result->fetch_assoc()): ?>
                <tr>

                    <td><?php echo $order['user_id']; ?></td>
                    <td><?php echo $order['food_item_id']; ?></td>
                    <td><?php echo $order['name']; ?></td> 
                    <td><?php echo $order['number']; ?></td>
                    <td><?php echo $order['address']; ?></td>
                
                    <td><a href="view_order.php?order_id=<?php echo $order['id']; ?>" class="btn">View Order</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
