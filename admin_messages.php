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

$sql = "SELECT * FROM contact_messages";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - Contact Messages</title>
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
            <?php
            if (isset($_SESSION['admin'])) {
                echo '<div class="admin-info">';
                echo '<i class="bx bxs-user"></i> ' . $_SESSION['admin']['username'];
                echo '<form action="adlogout.php" method="POST" style="display:inline;">';
                echo '<button type="submit" name="admin_logout">Logout</button>';
                echo '</form>';
                echo '</div>';
            } else {
                echo '<a href="adminlogin.html" class="btn">Login</a>';
                echo '<a href="adminsignup.html" class="btn">Sign Up</a>';
            }
            ?>
        </div>
    </header>

    <section class="contact-messages">
        <h1>Contact Messages</h1>
        <?php
        if ($result->num_rows > 0) {
            echo "<table border='1'>";
            echo "<tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>";
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["id"] . "</td>";
                echo "<td>" . $row["name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["message"] . "</td>";
                echo "<td class='actions'>
                    <a href='delete_message.php?delete=" . $row["id"] . "'>Delete</a>
                </td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No messages found.";
        }

        $conn->close();
        ?>
    </section>
</body>
</html>
