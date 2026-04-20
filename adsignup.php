<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $admin_username = $_POST['username'];
    $admin_password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $admin_email = $_POST['email'];

    $sql = "INSERT INTO admin (username, password, email) VALUES ('$admin_username', '$admin_password', '$admin_email')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Signup successful!";
        header("Location: adminlogin.html");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
