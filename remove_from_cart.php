<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
   
    if (isset($_POST['item_id'])) {
        $item_id = $_POST['item_id'];

      
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart'][$item_id]);

     
            if (empty($_SESSION['cart'])) {
                unset($_SESSION['cart']);
            }

            header('Location: cart.php');
            exit();
        } else {
            echo "Cart is empty!";
        }
    } else {
        echo "No item ID provided!";
    }
} else {
    echo "Invalid request method!";
}
?>
