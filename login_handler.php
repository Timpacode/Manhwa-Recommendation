<?php
session_start();
require_once 'db.php'; // Include DB connection

// Check if form is submitted properly
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["username"]) && isset($_POST["password"])) {
    $uname = trim($_POST["username"]);
    $pword = trim($_POST["password"]);

    // Prepare SQL query to find the user
    $stmt = $conn->prepare("SELECT USER_ID, pword FROM tblperson WHERE Uname = ? OR EMAIL = ?");
    if (!$stmt) {
        $_SESSION["error"] = "Database error: " . $conn->error;
        header("Location: login.php");
        exit();
    }

    $stmt->bind_param("ss", $uname, $uname);
    $stmt->execute();
    $stmt->bind_result($userID, $stored_password);

    if ($stmt->fetch()) {
        // Compare plaintext passwords (switch to hashing for production)
        if ($pword === $stored_password) {
            $_SESSION["userid"] = $userID;
            $_SESSION["success"] = "Login successful!";
            header("Location: splash.php");
        } else {
            $_SESSION["error"] = "Incorrect password";
            header("Location: login.php");
        }
    } else {
        $_SESSION["error"] = "Username or email not found";
        header("Location: login.php");
    }

    $stmt->close();
    $conn->close();
    exit();
} else {
    $_SESSION["error"] = "Invalid request";
    header("Location: login.php");
    exit();
}
