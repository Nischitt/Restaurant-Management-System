<?php

$conn = new mysqli('localhost', 'root', '', 'food_ordering');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $sql = "DELETE FROM reservations WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Reservation deleted successfully";
    } else {
        echo "Error deleting reservation: " . $conn->error;
    }

    $conn->close();
    header("Location: admin_dashboard.php"); e
    exit();
}
?>
