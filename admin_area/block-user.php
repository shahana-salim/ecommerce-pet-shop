<?php
include('../includes/connect.php');

if(isset($_GET['block_user'])) {
    $block_id = $_GET['block_user'];
    $block_user = "UPDATE `user_table` SET status='blocked' WHERE user_id=$block_id";
    $result_block_user = mysqli_query($con, $block_user);
    
    if($result_block_user) {
        echo "<script>alert('User blocked successfully')</script>";
        echo "<script>window.open('list-users.php', '_self')</script>";
    } else {
        echo "<script>alert('Error blocking user')</script>";
        echo "<script>window.open('list-users.php', '_self')</script>";
    }
}
?>
