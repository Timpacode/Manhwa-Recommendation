<?php
session_start();
require_once 'db.php';  // Include your database connection file

// Function to check if the user is logged in
function is_logged_in() {
    return isset($_SESSION['userid']);
}

// Redirect to login page if not logged in
function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

// Get user data from the database
function get_user_data($conn, $user_id) {
    $stmt = $conn->prepare("SELECT USER_ID, Uname, EMAIL, avatar FROM tblperson WHERE USER_ID = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Handle login if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Clean the inputs
    $uname = trim($_POST["username"]);
    $pword = trim($_POST["password"]);

    // Prepare SQL query to fetch the user's password by 'username' or 'email'
    $stmt = $conn->prepare("SELECT USER_ID, pword FROM tblperson WHERE Uname = ? OR EMAIL = ?");
    
    // Check if the statement preparation was successful
    if ($stmt === false) {
        $_SESSION["error"] = "SQL query preparation failed: " . $conn->error;
        header("Location: login.php");
        exit();  // Ensure no further code is executed after redirect
    }

    // Bind the parameters (for security to prevent SQL injection)
    $stmt->bind_param("ss", $uname, $uname);
    $stmt->execute();
    $stmt->bind_result($userID, $stored_password);

    // If user is found
    if ($stmt->fetch()) {
        // Compare plain text password
        if ($pword === $stored_password) {
            // Password is correct, set session variables and redirect to splash.php
            $_SESSION["userid"] = $userID;  // Store the USER_ID in session
            $_SESSION["success"] = "Login successful! Redirecting to splash page.";
            header("Location: splash.php");
            exit();  // Ensure no further code is executed after redirection
        } else {
            // If password doesn't match
            $_SESSION["error"] = "Incorrect password";
            header("Location: login.php");
            exit();
        }
    } else {
        // If no user was found
        $_SESSION["error"] = "Username not found";
        header("Location: login.php");
        exit();  // Ensure no further code is executed after redirection
    }

    // Close the prepared statement
    $stmt->close();
}

// If the user is logged in, you can retrieve their data
if (is_logged_in()) {
    $user_data = get_user_data($conn, $_SESSION['userid']);
    // You can now use $user_data to display user information
}

// Do NOT close the database connection here to avoid premature closing
// $conn->close();
?>