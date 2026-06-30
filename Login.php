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
    <div class="login-background">
        <div class="underline"></div>
        <div class="highlight">ACCOUNT</div>
        <div class="underline"></div>   

        <!-- Login Form -->
        <div class="auth-container">
            <div class="auth-form" id="login-form">
                <h2>Login</h2>

                <!-- Display Success or Error Message -->
                <?php
                session_start();
                if (isset($_SESSION["error"])) {
                    echo "<p style='color:red;'>" . $_SESSION["error"] . "</p>";
                    unset($_SESSION["error"]);  // Clear error message after displaying
                }

                if (isset($_SESSION["success"])) {
                    echo "<p style='color:green;'>" . $_SESSION["success"] . "</p>";
                    unset($_SESSION["success"]);  // Clear success message after displaying
                }
                ?>

                <form id="loginForm" method="post" action="Loginhandler.php">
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
                <p>Don't have an account? <a href="#" onclick="showSignup()">Sign up</a></p>
            </div>

            <!-- Signup Form (hidden initially) -->
            <div class="auth-form" id="signup-form" style="display:none;">
                <h2>Sign Up</h2>
                <form id="signupForm" method="post" action="register_insert.php">
                    <div class="form-group">
                        <label for="signup-username">Username</label>
                        <input type="text" id="signup-username" name="username" required>
                        <p id="usernameError" class="error" style="display:none;">Username is required</p>
                    </div>
                    <div class="form-group">
                        <label for="signup-email">Email</label>
                        <input type="email" id="signup-email" name="email" required>
                        <p id="emailError" class="error" style="display:none;">Please enter a valid email</p>
                    </div>
                    <div class="form-group">
                        <label for="signup-password">Password</label>
                        <input type="password" id="signup-password" name="password" required>
                        <p id="passwordError" class="error" style="display:none;">Password must be at least 6 characters</p>
                    </div>
                    <div class="form-group">
                        <label for="signup-confirm">Confirm Password</label>
                        <input type="password" id="signup-confirm" name="confirm_password" required>
                        <p id="confirmPasswordError" class="error" style="display:none;">Passwords do not match</p>
                    </div>
                    <button type="submit" name="action" value="signup" class="auth-button">SIGN UP</button>
                </form>
                <p>Already have an account? <a href="#" onclick="showLogin()">Login</a></p>
            </div>
        </div>

        <!-- Footer -->
        <footer class="footer">
            © 2025 Manhwa Haven. All rights reserved.
        </footer>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword() {
            var passwordField = document.getElementById("login-password");
            var type = passwordField.type === "password" ? "text" : "password";
            passwordField.type = type;
        }

        // Show Signup Form
        function showSignup() {
            document.getElementById('login-form').style.display = 'none';
            document.getElementById('signup-form').style.display = 'block';
        }

        // Show Login Form
        function showLogin() {
            document.getElementById('signup-form').style.display = 'none';
            document.getElementById('login-form').style.display = 'block';
        }
    </script>
</body>
</html>
