<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Users</title>
    <link rel="stylesheet" type="text/css" href="admin.css">

    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <style>
        .hidden {
            display: none;
        }
    </style>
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
            session_start();
            if (isset($_SESSION['admin'])) {
                echo '<div class="admin-info">';
                echo '<i class="bx bxs-user"></i> ' . $_SESSION['admin']['username'];
                echo '<form action="adlogout.php" method="POST" style="display:inline;">';
                echo '<button type="submit" name="admin_logout">Logout</button>';
                echo '</form>';
                echo '</div>';
            }    else {
                echo '<a href="adminlogin.html" class="btn">Login</a>';
                echo '<a href="adminsignup.html" class="btn">Sign Up</a>';
            }
            ?>
        </div>
    </header>
    
    <button onclick="toggleForm()">Add New User</button>

    <div id="userForm" class="hidden">
        <h2>Add / Update User</h2>
        <form action="admin_user.php" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <br>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <br>
            <input type="hidden" name="id" id="id">
            <input type="submit" name="submit" value="Submit">
        </form>
    </div>

    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "food_ordering";

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "SELECT * FROM users";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Created At</th><th>Actions</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["username"] . "</td>";
            echo "<td>" . $row["email"] . "</td>";
            echo "<td>" . $row["created_at"] . "</td>";
            echo "<td class='actions'>
                <button onclick=\"editUser(" . $row["id"] . ", '" . $row["username"] . "', '" . $row["email"] . "')\">Edit</button> | 
                <a href='admin_user.php?delete=" . $row["id"] . "'>Delete</a>
            </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No users found.";
    }

    $conn->close();
    ?>

    <script>
        function toggleForm() {
            var form = document.getElementById("userForm");
            if (form.classList.contains("hidden")) {
                form.classList.remove("hidden");
            } else {
                form.classList.add("hidden");
            }
        }

        function editUser(id, username, email) {
            document.getElementById("id").value = id;
            document.getElementById("username").value = username;
            document.getElementById("email").value = email;
            toggleForm();
        }
    </script>
</body>
</html>
