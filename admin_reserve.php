<?php
session_start();

// Check if the user is an admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel - Food Ordering System</title>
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
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #333;
            color: white;
        }
        .center {
            text-align: center;
        }
        .button {
            background-color: #4CAF50;
            border: none;
            color: white;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            margin: 4px 2px;
            cursor: pointer;
        }
        .button.delete {
            background-color: #f44336;
        }
    </style>
    <main>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Time</th>
                <th>Guests</th>
                <th>Table</th>
                <th>Special Requests</th>
                <th class="center">Actions</th>
            </tr>
            <?php
            // Connect to the database
            $conn = new mysqli('localhost', 'root', '', 'food_ordering');
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch reservations
            $sql = "SELECT * FROM reservations";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>" . $row["name"] . "</td>
                        <td>" . $row["email"] . "</td>
                        <td>" . $row["phone"] . "</td>
                        <td>" . $row["date"] . "</td>
                        <td>" . $row["time"] . "</td>
                        <td>" . $row["guests"] . "</td>
                        <td>" . $row["table_number"] . "</td>
                        <td>" . $row["special_requests"] . "</td>
                        <td class='center'>
                            <form action='deleteReservation.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='id' value='" . $row["id"] . "'>
                                <button type='submit' class='button delete'>Delete</button>
                            </form>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='9' class='center'>No reservations found</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </main>
</body>
</html>
