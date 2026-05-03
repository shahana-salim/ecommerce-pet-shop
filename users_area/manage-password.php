<?php
// session_start();
include('../includes/connect.php');
include('../includes/check-user-status.php');

if (isset($_GET['manage_password'])) {
    $user_email = $_SESSION['user_email'];
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$user_email'";
    $result_query = mysqli_query($con, $select_query);
    $row_fetch = mysqli_fetch_assoc($result_query);
    $user_id = $row_fetch['user_id'];

    if (isset($_POST['submit'])) {
        $update_id = $user_id;
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Check password strength
        if (strlen($new_password) < 8 || !preg_match('/[!@#$%^&*]/', $new_password)) {
            echo "<script>alert('Password must be at least 8 characters long and include at least one special character.')</script>";
        } else if ($new_password !== $confirm_password) {
            echo "<script>alert('Passwords do not match.')</script>";
        } else {
            $hash_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_data = "UPDATE `user_table` SET user_password='$hash_password' WHERE user_id=$update_id";
            $result_query_update = mysqli_query($con, $update_data);
            if ($result_query_update) {
                echo "<script>alert('Password changed successfully.')</script>";
            } else {
                echo "<script>alert('Error updating password: " . mysqli_error($con) . "')</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Password</title>
    <link rel="stylesheet" href="manage-account.css">
    <style>
            .form-group .error {
            color: #d9534f;
            margin-top:5px;
            font-size: 12px;
        }
    </style>
    <script>
        function validatePassword() {
            const password = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const errorElement = document.getElementById('password-error');
            const confirmErrorElement = document.getElementById('confirm-password-error');

            // Regular expression for password validation
            const regex = /^(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;

            // Check password strength
            if (!regex.test(password)) {
                errorElement.textContent = 'Password must be at least 8 characters long and include at least one special character.';
                return false;
            } else {
                errorElement.textContent = '';
            }

            // Check if passwords match
            if (password && confirmPassword && password !== confirmPassword) {
                confirmErrorElement.textContent = 'Passwords do not match.';
                return false;
            } else {
                confirmErrorElement.textContent = '';
            }

            return true; // Validation passed
        }

        // Add event listeners for real-time validation
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('new_password').addEventListener('input', validatePassword);
            document.getElementById('confirm_password').addEventListener('input', validatePassword);
        });
    </script>
</head>
<body>
    <main class="main-content">
        <header>
            <h1>Manage Password</h1>
        </header>
        <div class="edit-account-container">
            <form action="" method="post" onsubmit="return validatePassword()">
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" required>
                    <div class="error" id="password-error"></div>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                    <div class="error" id="confirm-password-error"></div>
                </div>
                <!-- <div class="error" id="password-error" style="color: red;"></div> -->
                <button type="submit" name="submit">Change Password</button>
            </form>
        </div>
    </main>
</body>
</html>
