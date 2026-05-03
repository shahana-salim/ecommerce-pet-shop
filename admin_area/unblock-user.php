<?php
include('../includes/connect.php');

if (isset($_GET['unblock_user'])) {
    $user_id = $_GET['unblock_user'];
    $update_query = "UPDATE `user_table` SET status='active' WHERE user_id='$user_id'";
    $result = mysqli_query($con, $update_query);

    if ($result) {
        echo "<script>alert('User unblocked successfully'); window.open('list-users.php', '_self');</script>";
    } else {
        echo "<script>alert('Error unblocking user'); window.open('list-users.php', '_self');</script>";
    }
}
?>
