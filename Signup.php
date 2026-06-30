<?php
session_start();
require_once 'db.php';  // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Clean the inputs
    $uname = trim($_POST["username"]);
    $pword = trim($_POST["password"]);

    // Prepare SQL query to fetch the user's password by 'username' or 'email'
    $stmt = $conn->prepare("SELECT USER_ID, pword FROM tblperson WHERE Uname = ? OR EMAIL = ?");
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
            exit();  // Ensure no further code is executed after redirection
        }
    } else {
        // If no user was found
        $_SESSION["error"] = "Username not found";
        header("Location: login.php");
        exit();  // Ensure no further code is executed after redirection
    }

    // Close the prepared statement
    $stmt->close();
    $conn->close();  // Close the database connection
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login | Manhwa Haven</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="sample/RealIcon.png" type="image/jpeg">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Login.css">
</head>
<body>
    <div class="underline"></div>
    <div class="highlight">ACCOUNT</div>
    <div class="underline"></div>   

    <!-- Login Form -->
    <div class="auth-container">
        <div class="auth-form" id="login-form">
            <h2>Login</h2>

            <!-- Display Success or Error Message -->
            <?php
            if (isset($_SESSION["error"])) {
                echo "<p style='color:red;'>" . $_SESSION["error"] . "</p>";
                unset($_SESSION["error"]);
            }

            if (isset($_SESSION["success"])) {
                echo "<p style='color:green;'>" . $_SESSION["success"] . "</p>";
                unset($_SESSION["success"]);
            }
            ?>

            <form id="loginForm" method="post" action="login.php">
                <div class="form-group">
                    <label for="login-username">Username or Email</label>
                    <input type="text" id="login-username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="login-password">Password</label>
                    <input type="password" id="login-password" name="password" required>
                    <button type="button" class="show-password" onclick="togglePassword()">👁️</button>
                </div>
                <button type="submit" name="action" value="login" class="auth-button">LOGIN</button>
            </form>
            <p>Don't have an account? <a href="signup.php">Sign up</a></p>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        © 2025 Manhwa Haven. All rights reserved.
    </footer>

    <script>
        // Toggle password visibility
        function togglePassword() {
            var passwordField = document.getElementById("login-password");
            var type = passwordField.type === "password" ? "text" : "password";
            passwordField.type = type;
        }
    </script>
</body>
</html>
