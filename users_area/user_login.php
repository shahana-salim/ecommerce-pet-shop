<?php
include('../includes/connect.php');
@session_start();
include('../functions/common-function.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
            position: relative;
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
        .form-group .eye-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
        }
        .form-group .login-button {
            width: 100%;
            padding: 15px;
            margin-top:20px;
            background-color: #007BFF;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
        }
        .form-group .login-button:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }
        .form-group .login-button:active {
            background-color: #004494;
        }
        /* .form-group .error {
            color: #d9534f;
            font-size: 12px;
        } */
        .signup-link {
            color: #555;
            text-align: center;
        }
        .signup-link a {
            color: #007BFF;
            /* text-decoration: none; */
        }
        .signup-link a:hover {
            text-decoration: underline;
        }
        .forgot{
            color: #007BFF;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Login</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <!-- <div class="error" id="email-error"></div> -->
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <!-- <div class="error" id="password-error"></div> -->
            </div>
            <!-- <a href="forgot-password.php" class="forgot">Forgot password?</a> -->
            <div class="form-group">
                <input type="submit" name="login-button" class="login-button" value="Login">
            </div>
            <p class="signup-link">Don't have an account? <a href="user_registration.php">Sign up</a> here</p>
        </form>
    </div>
   
</body>
</html>
<?php

if (isset($_POST['login-button'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

      // Check if the user is an admin
      $admin_query = "SELECT * FROM `admin_login` WHERE email = '$email'";
      $admin_result = mysqli_query($con, $admin_query);
      $admin_count = mysqli_num_rows($admin_result);
      
      if ($admin_count > 0) {
          // If the email is found in the admin table
          $admin_data = mysqli_fetch_assoc($admin_result);
  
          // Verify password for admin
          if ($password === $admin_data['password']) {
              // Admin login successful
              $_SESSION['admin_email'] = $email;
              $_SESSION['admin_id'] = $admin_data['id']; // Store admin id in session
              echo "<script>alert('Admin login successful'); window.open('../admin_area/admin-panel.php', '_self');</script>";
          } else {
              echo "<script>alert('Invalid admin password');</script>";
          }
      } else {
    $select_query = "SELECT * FROM `user_table` WHERE user_email = '$email'";
    $result = mysqli_query($con, $select_query);
    $row_count = mysqli_num_rows($result);
    $row_data = mysqli_fetch_assoc($result);

    // Check if user is found
    if ($row_count > 0) {
        // Check if user is blocked
        if ($row_data['status'] === 'blocked') {
            echo "<script>alert('Your account is blocked. Please contact support.');</script>";
            return;
        }

        // Verify password
        if (password_verify($password, $row_data['user_password'])) {
            $_SESSION['user_email'] = $email;
            $_SESSION['user_id'] = $row_data['user_id']; // Set user_id in session
                echo "<script>alert('Login successful'); window.open('../home-page.php', '_self');</script>";
        } else {
            echo "<script>alert('Invalid password');</script>";
        }
    } else {
        echo "<script>alert('Invalid login');</script>";
    }
}
}
?>
