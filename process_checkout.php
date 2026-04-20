<?php
session_start();


if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$address = $_POST['address'] ?? '';
$payment_method = $_POST['payment'] ?? '';
$total = 0;


if (!isset($_SESSION['user']['id'])) {
    die("User not logged in!");
}
$user_id = $_SESSION['user']['id'];

=
$conn->begin_transaction();

try {
=
    $sql = "INSERT INTO orders (user_id, address, payment_method, total) VALUES (?, ?, ?, 0)";
    $stmt = $conn->prepare($sql);
    
    if (!$stmt) {
        throw new Exception("Order insert statement failed: " . $conn->error);
    }

    $stmt->bind_param("iss", $user_id, $address, $payment_method);
    
    if (!$stmt->execute()) {
        throw new Exception("Error inserting order: " . $stmt->error);
    }

   
    $order_id = $stmt->insert_id;

    
    foreach ($_SESSION['cart'] as $item) {
      
        $item_id = $item['id'] ?? 0;
        $quantity = max(1, (int)($item['quantity'] ?? 1));

        
        $sql = "SELECT price FROM food_items WHERE id = ?";
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            throw new Exception("Food item select statement failed: " . $conn->error);
        }

        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            throw new Exception("Food item ID $item_id not found.");
        }

        $row = $result->fetch_assoc();
        $item_price = $row['price'];
        $item_total = $item_price * $quantity;
        $total += $item_total;

       
        $insert_item_sql = "INSERT INTO order_items (order_id, food_item_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt_item = $conn->prepare($insert_item_sql);
        
        if (!$stmt_item) {
            throw new Exception("Order items insert statement failed: " . $conn->error);
        }

        $stmt_item->bind_param("iiid", $order_id, $item_id, $quantity, $item_total);

        if (!$stmt_item->execute()) {
            throw new Exception("Error inserting order item: " . $stmt_item->error);
        }
    }

  
    $update_total_sql = "UPDATE orders SET total = ? WHERE id = ?";
    $stmt_total = $conn->prepare($update_total_sql);

    if (!$stmt_total) {
        throw new Exception("Total update statement failed: " . $conn->error);
    }

    $stmt_total->bind_param("di", $total, $order_id);

    if (!$stmt_total->execute()) {
        throw new Exception("Error updating total price: " . $stmt_total->error);
    }

    $conn->commit();

   
    unset($_SESSION['cart']);

  =
    header('Location: confirmation.php?order_success=true');
    exit;

} catch (Exception $e) {
 -
    $conn->rollback();
    die("Error: " . $e->getMessage());
}

$conn->close();
?>
