<?php
session_start();

// Enable error reporting to help diagnose the issue
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check if admin is logging out
if (isset($_POST['admin_logout'])) {
    if (isset($_SESSION['admin'])) {
        unset($_SESSION['admin']); // Unset the session variable
         

        // Redirect to the login page after logout
        header("Location: adminlogin.html");
        exit();
    } else {
        echo "No admin session found.";
    }
} else {
    echo "Invalid request.";
}
?>
