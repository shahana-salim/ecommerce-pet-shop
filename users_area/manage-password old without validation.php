<?php
session_start();
if(isset($_GET['manage_password'])){
    $user_email=$_SESSION['user_email'];
    $select_query="select * from `user_table` where user_email='$user_email'";
    $result_query=mysqli_query($con,$select_query);
    $row_fetch=mysqli_fetch_assoc($result_query);
    $user_id=$row_fetch['user_id'];
    $user_password=$row_fetch['user_password'];
    if(isset($_POST['submit'])){
        $update_id=$user_id;
        $new_password=$_POST['new_password'];
        $hash_password=password_hash($new_password,PASSWORD_DEFAULT);
        $confirm_password=$_POST['confirm_password'];
        if($new_password!=$confirm_password){
            echo "<script>alert('Password do not match')</script>";
        }
        else{
        // update query
        $update_data="update `user_table` set user_password='$hash_password' where user_id=$update_id";
        $result_query_update=mysqli_query($con,$update_data);
        if($result_query_update){
            echo "<script>alert('password changed successfully')</script>";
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
    <title>manage Account</title>
    <link rel="stylesheet" href="manage-account.css">
</head>
<body>
    <main class="main-content">
        <header>
            <h1>Manage Password</h1>
        </header>
        <div class="edit-account-container">
            <form action="" method="post">
                <div class="form-group">
                    <label for="new_password">New Password:</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
               
                <button type="submit" name="submit">Change Password</button>
            </form>
        </div>
    </main>
</body>
</html>
