<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

// Get user data
$user_id = $_SESSION['userid'];
$sql = "SELECT USER_ID, Uname, EMAIL, avatar FROM tblperson WHERE USER_ID = ?";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - ManhwaReco</title>
    <style>
        :root {
            --primary-color: #ff7f2a;
            --primary-hover: #ff9f5a;
            --success-bg: #dff0d8;
            --success-text: #3c763d;
            --error-bg: #f2dede;
            --error-text: #a94442;
            --background-color: rgba(0, 0, 0, 0.8);
            --text-color: white;
            --secondary-color: purple;
        }
        
        body {
            font-family: 'Montserrat', Arial, sans-serif;
            background-color: var(--background-color);
            margin: 0;
            padding: 20px;
            line-height: 1.6;
            color: var(--text-color);
            text-align: center;
        }
        
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(0, 0, 0, 0.7);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(255,127,42,0.5);
            color: var(--text-color);
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--primary-color);
        }
        
        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 40px;
            display: block;
            border: 4px solid var(--primary-color);
            transition: all 0.3s ease;
        }
        
        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255,127,42,0.5);
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-color);
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--primary-color);
            border-radius: 5px;
            font-size: 16px;
            transition: border 0.3s;
            background-color: rgba(255,255,255,0.1);
            color: var(--text-color);
        }
        
        .form-group input:focus {
            border-color: var(--primary-hover);
            outline: none;
            box-shadow: 0 0 5px rgba(255,127,42,0.5);
            background-color: rgba(255,255,255,0.2);
        }
        
        .form-group input[readonly] {
            background-color: rgba(255,255,255,0.1);
            color: #ccc;
            cursor: not-allowed;
        }
        
        .btn {
            background: linear-gradient(135deg, #7b2ff7, #f107a3);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 18px;
            font-family: 'Montserrat', sans-serif;
            box-shadow: 0 4px 8px rgba(241, 7, 163, 0.4);
            transition: background 0.3s ease, box-shadow 0.3s ease, transform 0.2s ease;
            display: inline-block;
            text-align: center;
            user-select: none;
        }
        
        .btn:hover {
            background: linear-gradient(135deg, #f107a3, #7b2ff7);
            box-shadow: 0 6px 12px rgba(123, 47, 247, 0.6);
            transform: translateY(-2px);
        }
        
        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(241, 7, 163, 0.7);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #6c757d, #5a6268);
            color: white;
            box-shadow: 0 4px 8px rgba(90, 98, 104, 0.4);
        }
        
        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268, #6c757d);
            box-shadow: 0 6px 12px rgba(108, 117, 125, 0.6);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            box-shadow: 0 4px 8px rgba(200, 35, 51, 0.4);
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, #c82333, #dc3545);
            box-shadow: 0 6px 12px rgba(220, 53, 69, 0.6);
        }
        
        .message {
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
            font-weight: 500;
            color: var(--text-color);
        }
        
        .success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border-left: 4px solid var(--success-text);
        }
        
        .error {
            background-color: var(--error-bg);
            color: var(--error-text);
            border-left: 4px solid var(--error-text);
        }
        
        .avatar-upload {
            text-align: center;
            margin: 25px 0;
        }
        
        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .loading {
            position: relative;
            pointer-events: none;
            opacity: 0.7;
        }
        
        .loading::after {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        @media (max-width: 600px) {
            .profile-container {
                padding: 20px;
            }
            
            .button-group {
                flex-direction: column;
                gap: 10px;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-header">
            <h1>Edit Your Profile</h1>
            <p>Update your account information</p>
        </div>

        <!-- Display messages if any -->
        <?php if (isset($_SESSION['message'])): ?>
            <div class="message <?php echo $_SESSION['message_type']; ?>">
                <?php 
                    echo $_SESSION['message']; 
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>

        <!-- Avatar Section -->
        <div class="avatar-upload">
            <img src="<?php echo htmlspecialchars($user['avatar'] ?? 'assets\avatars\default.jpg'); ?>" 
                 alt="assets\avatars\default.jpg" class="profile-avatar" id="avatar-preview">
            <form id="avatar-form" enctype="multipart/form-data">
                <input type="file" name="avatar" id="avatar-upload" accept="image/*" style="display: none;">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('avatar-upload').click()">
                    Choose Image
                </button>
                <button type="submit" class="btn" id="avatar-submit-btn">Upload Avatar</button>
            </form>
            <div id="avatar-message" class="message" style="display: none;"></div>
        </div>

        <!-- Profile Form -->
        <form id="profile-form" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo htmlspecialchars($user['Uname']); ?>" readonly>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user['EMAIL']); ?>">
            </div>

            <div class="form-group">
                <label for="current_password">Current Password (required for changes)</label>
                <input type="password" id="current_password" name="current_password">
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password">
            </div>

        <div class="button-group">
                <button type="submit" class="btn" id="profile-submit-btn">Update Profile</button>
                <a href="sample.php" class="btn btn-secondary">Cancel</a>
                <a href="sample.php" class="btn btn-danger">Back to Home</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
            <div id="profile-message" class="message" style="display: none;"></div>
        </form>
    </div>

    <script>
        // Helper function to show messages
        function showMessage(element, message, type) {
            element.textContent = message;
            element.className = `message ${type}`;
            element.style.display = 'block';
            setTimeout(() => {
                element.textContent = '';
                element.className = 'message';
                element.style.display = 'none';
            }, 5000);
        }

        // Toggle loading state
        function setLoading(button, isLoading) {
            if (isLoading) {
                button.classList.add('loading');
                button.disabled = true;
            } else {
                button.classList.remove('loading');
                button.disabled = false;
            }
        }

        // Preview avatar before upload with validation
        document.getElementById('avatar-upload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const messageElement = document.getElementById('avatar-message');
            
            if (!file) return;
            
            // Client-side validation
            const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                showMessage(messageElement, 'Only JPG, PNG, GIF, or WEBP images allowed', 'error');
                e.target.value = '';
                return;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                showMessage(messageElement, 'Image must be less than 2MB', 'error');
                e.target.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        });

        // Avatar upload handler
        document.getElementById('avatar-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = this;
            const messageElement = document.getElementById('avatar-message');
            const submitBtn = document.getElementById('avatar-submit-btn');
            
            // Validate file was selected
            if (!form.avatar.files[0]) {
                showMessage(messageElement, 'Please select an image first', 'error');
                return;
            }

            setLoading(submitBtn, true);
            
            try {
                const formData = new FormData(form);
                const response = await fetch('upload_avatar.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                
                if (data.success) {
                    showMessage(messageElement, data.message, 'success');
                    if (data.avatar_url) {
                        document.getElementById('avatar-preview').src = data.avatar_url;
                    }
                } else {
                    throw new Error(data.message || 'Upload failed');
                }
            } catch (error) {
                console.error('Upload error:', error);
                showMessage(messageElement, error.message, 'error');
            } finally {
                setLoading(submitBtn, false);
            }
        });

        // Profile update handler
        document.getElementById('profile-form').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = this;
            const messageElement = document.getElementById('profile-message');
            const submitBtn = document.getElementById('profile-submit-btn');
            
            setLoading(submitBtn, true);
            
            try {
                const formData = new FormData(form);
                const response = await fetch('update_profile.php', {
                    method: 'POST',
                    body: formData
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }

                const data = await response.json();
                
                if (data.success) {
                    showMessage(messageElement, data.message, 'success');
                    if (data.redirect) {
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 1500);
                    }
                } else {
                    throw new Error(data.message || 'Update failed');
                }
            } catch (error) {
                console.error('Update error:', error);
                showMessage(messageElement, error.message, 'error');
            } finally {
                setLoading(submitBtn, false);
            }
        });
    </script>
</body>
</html>

<?php
// Close connection when done
if (isset($conn)) {
    $conn->close();
}
?> 