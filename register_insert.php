<?php
session_start();  // Start the session

// Include your database connection
require_once 'db.php';

// Check if the form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data and clean it
    $Uname = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $pword = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);

    // Validate if passwords match
    if ($pword !== $confirm_password) {
        $_SESSION["error"] = "Passwords do not match.";
        header("Location: Login.php");  // Redirect to login page
        exit();
    }

    // Prepare SQL query to check if the username or email already exists
    $stmt = $conn->prepare("SELECT * FROM tblperson WHERE Uname = ? OR EMAIL = ?");
    $stmt->bind_param("ss", $Uname, $email);
    $stmt->execute();
    $stmt->store_result();  // Use this instead of get_result()

    // If a user with the same username or email already exists
    if ($stmt->num_rows > 0) {
        $_SESSION["error"] = "Username or email already exists.";
        $stmt->close();
        header("Location: Login.php");  // Redirect back to the login page
        exit();
    }
    $stmt->close();  // Close the select statement

    // Prepare SQL query to insert the new user into the database
    $stmt = $conn->prepare("INSERT INTO tblperson (Uname, EMAIL, pword, usertype) VALUES (?, ?, ?, 'users')");
    $stmt->bind_param("sss", $Uname, $email, $pword);  // Use the plain password here

    // Execute the query and check if insertion is successful
    if ($stmt->execute()) {
        $_SESSION["success"] = "Sign up successful! You can now log in.";
        $stmt->close();
        header("Location: Login.php");  // Redirect to the login page
        exit();  // Ensure no further code is executed
    } else {
        $_SESSION["error"] = "Error: Could not register user.";
        $stmt->close();
        header("Location: Login.php");  // Redirect back to the login page
        exit();
    }
}

// Close the database connection
$conn->close();
?>