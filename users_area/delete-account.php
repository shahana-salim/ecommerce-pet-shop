<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Account</title>
    <style>
        .delete-account-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            max-width: 100%;
            margin: 0 auto;
          
        }
        .delete-account-container h3 {
            margin-bottom: 30px;
            font-size: 18px;
            color: #333;
        }
        .delete-account-container button {
            margin: 10px;
            width:30em;
            padding: 12px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: #fff;
            transition: background-color 0.3s;
        }
        .delete-account-container button.delete {
            background-color: #e74c3c;
        }
        .delete-account-container button.delete:hover {
            background-color: #c0392b;
        }
        .delete-account-container button.cancel {
            background-color:#28a745;
            color: #fff;
            display: inline-block;
        }
        .delete-account-container button.cancel:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="delete-account-container">
        <h3>Are you sure you want to delete your account?</h3>
        <form action="" method="POST">
            <button type="submit" name="delete" class="delete">Delete Account</button>
            <button type="submit" name="dont_delete" class="cancel">Don't Delete Account</button>
        </form>
    </div>
</body>
</html>
<?php
include('../includes/connect.php');
include('../includes/check-user-status.php');
// session_start();
$user_email=$_SESSION['user_email'];
if(isset($_POST['delete'])){
    $delete_query="Delete from `user_table` where user_email='$user_email'";
    $result=mysqli_query($con,$delete_query);
    if($result){
        // session_destroy();
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        echo "<script>alert('Account deleted successfully')</script>";
        echo "<script>window.open('../home-page.php','_self')</script>";
    }
}
if(isset($_POST['dont_delete'])){
    echo "<script>window.open('user-profile.php','_self')</script>";
}
?>