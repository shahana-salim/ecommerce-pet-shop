<?php
include('../includes/connect.php');
include('../functions/common-function.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user registration Form</title>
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
        }
        .login{
            color:#555;
        }
        .login a{
            color:#007BFF;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Sign up Form</h1>
        <form action="" method="post">
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required>
                <div class="error" id="name-error"></div>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
                <div class="error" id="email-error"></div>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
                <div class="error" id="password-error"></div>
            </div>
            <div class="form-group">
                <label for="confirm-password">Confirm Password:</label>
                <input type="password" id="confirm-password" name="confirm-password" required>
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
if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $hash_password=password_hash($password,PASSWORD_DEFAULT);
    $confirm_password=$_POST['confirm-password'];
    $user_ip=getIPAddress();

    // select query
    $select_query="select * from `user_table` where user_email='$email'";
    $result=mysqli_query($con,$select_query);
    $rows_count=mysqli_num_rows($result);
    if($rows_count>0){
        echo "<script>alert('This email already exist')</script>";
    }
    else if($password!=$confirm_password){
        echo "<script>alert('Password do not match')</script>";
    }

    else{
    // insert query
    $insert_query="insert into `user_table` (user_name,user_email,user_password,user_ip) values('$name','$email','$hash_password','$user_ip')";
    $execute_query=mysqli_query($con,$insert_query);
    if($execute_query){
        $_SESSION['user_name'] = $name;//added session
        echo "<script>alert('Data inserted successfully')</script>";
    }
    else{
        die(mysqli_error($con));
    }
   }
//  selecting cart items
$select_cart_items="select * from `cart_details` where ip_address='$user_ip'";
$result_cart=mysqli_query($con,$select_cart_items);
$rows_count=mysqli_num_rows($result_cart);
if($rows_count>0){
    $_SESSION['user_email']=$email;
    echo "<script>alert('You have items in your cart')</script>";
    echo "<script>window.open('checkout.php','_self')</script>"; // in vdo,redirected to checkout.php
}else{
    echo "<script>window.open('../home-page.php','_self')</script>";
}


}
?>