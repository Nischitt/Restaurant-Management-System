<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Food Items</title>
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
    
    <button onclick="toggleForm()">Add New Food Item</button>

    <div id="foodForm" class="hidden">
        <h2>Add / Update Food Item</h2>
        <form action="admin_food.php" method="post" enctype="multipart/form-data">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <br>
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" required min="0" step="0.01" oninput="validatePrice()">
            <br>
            <br>
            <label for="image">Image:</label>
            <input type="file" id="image" name="image">
            <br>
            <label for="description">Description:</label>
            <textarea id="description" name="description"></textarea>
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

    $sql = "SELECT * FROM food_items";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Image</th><th>Description</th><th>Actions</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row["id"] . "</td>";
            echo "<td>" . $row["name"] . "</td>";
            echo "<td>" . $row["price"] . "</td>";
            echo "<td><img src='" . $row["image"] . "' width='100'></td>";
            echo "<td>" . $row["description"] . "</td>";
            echo "<td class='actions'>
                <button onclick=\"editFoodItem(" . $row["id"] . ", '" . $row["name"] . "', " . $row["price"] . ", '" . $row["description"] . "', '" . $row["image"] . "')\">Edit</button> | 
                <a href='admin_food.php?delete=" . $row["id"] . "'>Delete</a>
            </td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "No food items found.";
    }

    $conn->close();
    ?>

    <script>
        function toggleForm() {
            var form = document.getElementById("foodForm");
            if (form.classList.contains("hidden")) {
                form.classList.remove("hidden");
            } else {
                form.classList.add("hidden");
            }
        }

        function editFoodItem(id, name, price, description, image) {
            document.getElementById("id").value = id;
            document.getElementById("name").value = name;
            document.getElementById("price").value = price;
            document.getElementById("description").value = description;
            toggleForm();
        }


    </script>
</body>
</html>
