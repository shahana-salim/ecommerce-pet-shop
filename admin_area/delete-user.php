<?php
include('../includes/connect.php');
if(isset($_GET['delete_user'])){
    $delete_id=$_GET['delete_user'];
    $delete_user="DELETE FROM `user_table` WHERE user_id=$delete_id";
    $result_delete_user=mysqli_query($con,$delete_user);
    if($result_delete_user){
        echo "<script>alert('user deleted successfully')</script>";
        echo "<script>window.open('list-users.php','_self')</script>";
    }
}
?>