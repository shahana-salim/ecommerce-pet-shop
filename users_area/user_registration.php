<?php
include('../includes/connect.php');
include('../functions/common-function.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration Form</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            max-width: 500px;
            width: 100%;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            box-sizing: border-box;
            margin: 20px;
        }
        .form-container h1 {
            font-size: 26px;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }
        .form-group input:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
        }
        .form-group .signup {
            width: 100%;
            padding: 15px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
        }
        .form-group .signup:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }
        .form-group .signup:active {
            background-color: #004494;
        }
        .form-group .error {
            color: #d9534f;
            font-size: 12px;
            margin-top:5px;
        }
        .login {
            color: #555;
        }
        .login a {
            color: #007BFF;
        }
    </style>
    <script>
        function validatePassword() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            const errorElement = document.getElementById('password-error');
            const confirmErrorElement = document.getElementById('confirm-password-error');
            
            // Regular expression for password validation
            const regex = /^(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;

            if (!regex.test(password)) {
                errorElement.textContent = 'Password must be at least 8 characters long and include at least one special character.';
            } else {
                errorElement.textContent = '';
            }

            // Check if passwords match only if both fields are filled
            if (password && confirmPassword && password !== confirmPassword) {
                confirmErrorElement.textContent = 'Passwords do not match.';
            } else {
                confirmErrorElement.textContent = '';
            }
        }
        function validateEmail() {
            const email = document.getElementById('email').value;
            const emailError = document.getElementById('email-error');

            // Regular expression to ensure email ends with @gmail.com
            const regex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

            if (!regex.test(email)) {
                emailError.textContent = 'Please enter a valid Gmail address.';
            } else {
                emailError.textContent = '';
            }
        }
        // Add event listeners after the DOM is fully loaded
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('signup-form');
            form.addEventListener('submit', function(event) {
                // Trigger validation functions
                validatePassword();
                validateEmail();

                // Check if any error messages are present
                const passwordError = document.getElementById('password-error').textContent;
                const confirmPasswordError = document.getElementById('confirm-password-error').textContent;
                const emailError = document.getElementById('email-error').textContent;

                if (passwordError || confirmPasswordError || emailError) {
                    event.preventDefault(); // Prevent form submission
                }
            });
        });
    </script>
</head>
<body>
    <div class="form-container">
        <h1>Sign Up Form</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>
                <div class="error" id="name-error"></div>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required  oninput="validateEmail()">
                <div class="error" id="email-error"></div>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required oninput="validatePassword()">
                <div class="error" id="password-error"></div>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" required oninput="validatePassword()">
                <div class="error" id="confirm-password-error"></div>
            </div>
            <div class="form-group">
                <input type="submit" class="signup" value="Sign Up" name="submit">
            </div>
            <p class="login">Already have an account?<a href="user_login.php">Login</a> here</p>
        </form>
    </div>
</body>
</html>
<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $hash_password = password_hash($password, PASSWORD_DEFAULT);
    $confirm_password = $_POST['confirm-password'];
   

    // Password validation
    if (strlen($password) < 8 || !preg_match('/[!@#$%^&*]/', $password)) {
        echo "<script>alert('Password must be at least 8 characters long and include at least one special character.')</script>";
        return; // Exit if password is not valid
    }
    // Email domain validation
     if (!preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/', $email)) {
        echo "<script>alert('Please enter a valid Gmail address.')</script>";
        return; // Exit if email is not valid
    }
    // Check for existing email
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$email'";
    $result = mysqli_query($con, $select_query);
    $row_data = mysqli_fetch_assoc($result);

    // Check if email exists
    if ($row_data) {
        // Check if the user is blocked
        if ($row_data['status'] === 'blocked') {
            echo "<script>alert('Your account is blocked. You cannot create a new account.');</script>";
            return; // Exit if blocked
        }
        echo "<script>alert('This email already exists. Please use a different email.')</script>";
    } else if ($password != $confirm_password) {
        echo "<script>alert('Passwords do not match')</script>";
    } else {
        // Insert new user with default status 'active'
        $insert_query = "INSERT INTO `user_table` (user_name, user_email, user_password, status) VALUES ('$name', '$email', '$hash_password', 'active')";
        $execute_query = mysqli_query($con, $insert_query);

        if ($execute_query) {
            echo "<script>alert('Data inserted successfully')</script>";
            echo "<script>window.open('user_login.php','_self')</script>";
        } else {
            die(mysqli_error($con));
        }
    }

    
}
?>