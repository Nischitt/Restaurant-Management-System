<?php
session_start();

// Check if the user is an admin
if (!isset($_SESSION['admin'])) {
    header("Location: adlogin.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "food_ordering";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $description = trim($_POST['description']);
    $id = trim($_POST['id']);
    $image = $_FILES['image'];

    $errors = [];

    // Validate name
    if (empty($name)) {
        $errors[] = "Name is required";
    }

    // Validate price
    if (empty($price) || !is_numeric($price)) {
        $errors[] = "Valid price is required";
    }

    // Validate image
    if ($image['error'] == UPLOAD_ERR_OK) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($image['type'], $allowed_types)) {
            $errors[] = "Only JPG, PNG, and GIF files are allowed";
        }
        if ($image['size'] > 500000) {
            $errors[] = "Image size should not exceed 500KB";
        }
    } else {
        $errors[] = "Image upload failed";
    }

    if (empty($errors)) {
        $image_path = 'uploads/' . basename($image['name']);
        move_uploaded_file($image['tmp_name'], $image_path);

        if ($id) {
            $sql = "UPDATE food_items SET name=?, price=?, image=?, description=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sdssi", $name, $price, $image_path, $description, $id);
        } else {
            $sql = "INSERT INTO food_items (name, price, image, description) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sdss", $name, $price, $image_path, $description);
        }

        if ($stmt->execute()) {
            header("Location: food_list.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM food_items WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: food_list.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>
