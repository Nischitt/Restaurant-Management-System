<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $_SESSION['reservation_data'] = $_POST;

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $guests = $_POST["guests"];
    $table_number = $_POST["table"];
    $special_requests = $_POST["specialRequests"];
    $duration = $_POST["duration"];
    $end_time = $_POST["end_time"];

    
    $checkAvailabilitySql = "
    SELECT * FROM reservations
    WHERE table_number = '$table_number'
      AND date = '$date'
      AND (
          (time < '$end_time' AND ADDTIME(time, SEC_TO_TIME(duration * 3600)) > '$time') 
          OR
          (time >= '$time' AND time < '$end_time')  

    $result = $conn->query($checkAvailabilitySql);

    if ($result->num_rows > 0) {

        echo "<script>
                alert('Table is not available for the selected date and time. Please choose a different table or time.');
                window.location.href = 'reservation.php';
              </script>";
        exit();
    } else {
     
        $sql = "INSERT INTO reservations (name, email, phone, date, time, guests, table_number, special_requests, duration, end_time)
                VALUES ('$name', '$email', '$phone', '$date', '$time', '$guests', '$table_number', '$special_requests', '$duration', '$end_time')";

        if ($conn->query($sql) === TRUE) {
        
            unset($_SESSION['reservation_data']);
            header("Location: reserver_confirmation.php?status=success");
            exit();
        } else {
            header("Location: reserver_confirmation.php?status=failure");
            exit();
        }
    }

    $conn->close();
}
?>
