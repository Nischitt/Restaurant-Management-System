<?php
session_start();

// Redirect if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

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

// Ensure user is logged in
if (!isset($_SESSION['user']['id'])) {
    die("You must be logged in to checkout!");
}
$user_id = $_SESSION['user']['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $number = trim($_POST['number']);
    $address = trim($_POST['address']);
    $payment_method = trim($_POST['payment']);
    $total = 0;
    $total_quantity = 0; // Track total quantity

    // Validate input
    if (empty($name) || empty($number) || empty($address) || empty($payment_method)) {
        die("Please fill in all required fields.");
    }

    // Start transaction for data integrity
    $conn->begin_transaction();
    try {
        // Insert order with initial total and quantity as 0
        $sql = "INSERT INTO orders (user_id, name, number, address, payment_method, total, quantity) VALUES (?, ?, ?, ?, ?, 0, 0)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issss", $user_id, $name, $number, $address, $payment_method);

        if (!$stmt->execute()) {
            throw new Exception("Error inserting order: " . $stmt->error);
        }

        $order_id = $stmt->insert_id;

        // Process each cart item
        foreach ($_SESSION['cart'] as $cart_item) {
            $item_id = $cart_item['id'];
            $quantity = isset($cart_item['quantity']) ? (int)$cart_item['quantity'] : 1; // Ensure quantity is valid

            if ($quantity <= 0) {
                throw new Exception("Invalid quantity for food item ID: $item_id");
            }

            // Get food item price
            $price_query = "SELECT price FROM food_items WHERE id = ?";
            $stmt_price = $conn->prepare($price_query);
            $stmt_price->bind_param("i", $item_id);
            $stmt_price->execute();
            $result = $stmt_price->get_result();

            if ($result->num_rows === 0) {
                throw new Exception("Food item ID $item_id not found.");
            }

            $row = $result->fetch_assoc();
            $item_price = $row['price'];
            $item_total = $item_price * $quantity; // Calculate total price for this item
            $total += $item_total; // Add to total order price
            $total_quantity += $quantity; // Add to total quantity

            // Insert into order_items table
            $insert_item_sql = "INSERT INTO order_items (order_id, food_item_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt_item = $conn->prepare($insert_item_sql);
            $stmt_item->bind_param("iiid", $order_id, $item_id, $quantity, $item_total);

            if (!$stmt_item->execute()) {
                throw new Exception("Error inserting order item: " . $stmt_item->error);
            }
        }

        // Update total and quantity in orders table
        $update_total_sql = "UPDATE orders SET total = ?, quantity = ? WHERE id = ?";
        $stmt_total = $conn->prepare($update_total_sql);
        $stmt_total->bind_param("dii", $total, $total_quantity, $order_id);

        if (!$stmt_total->execute()) {
            throw new Exception("Error updating total price and quantity: " . $stmt_total->error);
        }

      
        $conn->commit();

        unset($_SESSION['cart']);

        header('Location: confirmation.php?order_success=true');
        exit;

    } catch (Exception $e) {
        $conn->rollback();
        die("Error: " . $e->getMessage());
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        .container { max-width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 5px; }
        .btn { background: green; color: white; padding: 10px; width: 100%; border: none; cursor: pointer; border-radius: 5px; }
        .btn:hover { background: darkgreen; }
    </style>
</head>
<body>

<div class="container">
    <h2>Checkout</h2>
    <form method="post">
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Number</label>
            <input type="text" name="number" required>
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" required>
        </div>

        <div class="form-group">
            <label>Payment Method</label>
            <select name="payment" required>
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="Esewa">Esewa</option>
            </select>
        </div>

        <button type="submit" class="btn">Place Order</button>
    </form>
</div>

</body>
</html>
