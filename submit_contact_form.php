<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>Thank you for contacting us. Your message has been successfully sent.</p>";
        echo '<a href="index.php">Go back to Home</a>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
        echo '<a href="index.php">Go back to Home</a>';
    }
}

$conn->close();
?>
