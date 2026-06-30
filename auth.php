<?php
session_start();
require_once 'db.php'; // Include DB connection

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
