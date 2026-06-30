<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Validation</title>
    <style>
        .error {
            color: red;
            font-size: 12px;
            display: none;
        }
    </style>
</head>
<body>

    <!-- Login Form -->
    <form id="loginForm">
        <div>
            <label for="username">Username:</label>
            <input type="text" id="username" name="username">
            <p id="usernameError" class="error">Username is required</p>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password">
            <p id="passwordError" class="error">Password is required</p>
        </div>
        <div>
            <label for="confirmPassword">Confirm Password:</label>
            <input type="password" id="confirmPassword" name="confirmPassword">
            <p id="confirmPasswordError" class="error">Passwords do not match</p>
        </div>
        <button type="submit">Login</button>
    </form>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent default form submission

            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            let isValid = true;

            // Basic validation for username
            if (username.trim() === "") {
                document.getElementById('usernameError').textContent = "Username is required";
                document.getElementById('usernameError').style.display = "block";
                isValid = false;
            } else {
                document.getElementById('usernameError').style.display = "none";
            }

            // Basic validation for password
            if (password.trim() === "") {
                document.getElementById('passwordError').textContent = "Password is required";
                document.getElementById('passwordError').style.display = "block";
                isValid = false;
            } else if (password.length < 6) {
                document.getElementById('passwordError').textContent = "Password must be at least 6 characters";
                document.getElementById('passwordError').style.display = "block";
                isValid = false;
            } else {
                document.getElementById('passwordError').style.display = "none";
            }

            // Check if passwords match
            if (password !== confirmPassword) {
                document.getElementById('confirmPasswordError').textContent = "Passwords do not match";
                document.getElementById('confirmPasswordError').style.display = "block";
                isValid = false;
            } else {
                document.getElementById('confirmPasswordError').style.display = "none";
            }

            // Submit form if validation passes
            if (isValid) {
                this.submit(); // You can call the server-side code to log in or register the user here
            }
        });
    </script>

</body>
</html>
