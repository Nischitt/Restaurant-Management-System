<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering";
$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];
    $update_sql = "UPDATE orders SET status = '$status' WHERE id = $order_id";
    if ($conn->query($update_sql) === TRUE) {
        echo "Order status updated successfully!";
    } else {
        echo "Error updating order status: " . $conn->error;
    }
}


$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($order_id > 0) {
    $order_sql = "SELECT * FROM orders WHERE id = $order_id";
    $order_result = $conn->query($order_sql);
    
    
    $food_items_sql = "SELECT food_items.name, food_items.price, order_items.quantity 
                       FROM order_items 
                       INNER JOIN food_items ON order_items.food_item_id = food_items.id 
                       WHERE order_items.order_id = $order_id";
    $food_items_result = $conn->query($food_items_sql);

    if ($order_result->num_rows > 0) {
        $order = $order_result->fetch_assoc();
    } else {
        echo "Order not found!";
        exit();
    }
} else {
    echo "Invalid order ID!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1200px;
            margin: 50px auto;
            background-color: #fff;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        h3 {
            text-align: center;
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
        }

        h4 {
            font-size: 22px;
            color: #444;
            margin-top: 40px;
            margin-bottom: 15px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 16px;
        }
        .table th {
            background-color: #333;
            color: white;
        }
        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .table tr:hover {
            background-color: #e0e0e0;
        }
        .table td {
            font-size: 15px;
        }
        .btn {
            display: inline-block;
            background-color: #333;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 30px;
            text-align: center;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn:hover {
            background-color: silver;
        }
        a {
            color: inherit;
            text-decoration: none;
        }

        a:visited {
            color: inherit;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
                margin: 10px;
            }
            
            h3 {
                font-size: 24px;
            }
            
            h4 {
                font-size: 18px;
            }
            
            .table th, .table td {
                padding: 10px;
                font-size: 14px;
            }
            
            .btn {
                width: 100%;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h3>Order Details</h3>
        <table class="table">
            <tr>
                <th>Order ID</th>
                <td><?php echo $order['id']; ?></td>
            </tr>
            <tr>
                <th>User ID</th>
                <td><?php echo $order['user_id']; ?></td>
            </tr>
            <tr>
                <th>Name</th>
                <td><?php echo $order['name']; ?></td>
            </tr>
            <tr>
                <th>Phone Number</th>
                <td><?php echo $order['number']; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo $order['address']; ?></td>
            </tr>
            <tr>
                <th>Payment Method</th>
                <td><?php echo $order['payment_method']; ?></td>
            </tr>
            <tr>
                <th>Total Amount</th>
                <td><?php echo $order['total']; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td><?php echo $order['status']; ?></td>
            </tr>
        </table>
        
        <h4>Food Items in Order</h4>
        <table class="table">
            <tr>
                <th>Food Item</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            <?php while ($food_item = $food_items_result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $food_item['name']; ?></td>
                <td><?php echo $food_item['quantity']; ?></td>
                <td><?php echo $food_item['price']; ?></td>
                <td><?php echo $food_item['quantity'] * $food_item['price']; ?></td>
                
        <td>
            <form method="post" style="display:inline;">
                <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                <select name="status" required>
                    <option value="" disabled selected>Select Status</option>
                    <option value="Pending" <?php if($order['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Processing" <?php if($order['status'] == 'Processing') echo 'selected'; ?>>Processing</option>
                    <option value="Completed" <?php if($order['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                    <option value="Cancelled" <?php if($order['status'] == 'Cancelled') echo 'selected'; ?>>Cancelled</option>
                </select>
                <button type="submit" name="update_status" class="btn">Update Status</button>
            </form>
        </td>
            </tr>
            <?php endwhile; ?>
        </table>
        
        
        <a href="admin_orders.php" class="btn">Back to Orders</a>
    </div>
</body>
</html>

<?php
$conn->close();
?>
