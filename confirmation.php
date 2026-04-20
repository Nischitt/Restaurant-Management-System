<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Confirmation</title>
</head>
<body>
    
    <?php
    if (isset($_GET['order_success']) && $_GET['order_success'] == 'true') {
        echo "<h1>Order Confirmation</h1>";
        echo "<p>Your Order has been successfully booked!</p>";
    } else {
        echo "<h1>Order Failed</h1>";
        echo "<p>Sorry, there was an error booking your order. Please try again later.</p>";
    }
    ?>
    
    <a href="index.php">Go back to Home</a>
</body>
</html>
