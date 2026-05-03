<?php
include('../includes/connect.php');

if (isset($_GET['cancel_order'])) {
    $cancel_id = $_GET['cancel_order'];
    $check_status = "SELECT `order_status` FROM `user_orders` WHERE `order_id` = $cancel_id";
    $result=mysqli_query($con,$check_status);
    $row=mysqli_fetch_assoc($result);

    if ($row) {
        if ($row['order_status'] === 'pending') {
            $cancel_status = "UPDATE `user_orders` SET `order_status` = 'canceled' WHERE `order_id` = $cancel_id";
            $result_query=mysqli_query($con,$cancel_status);
            if ($result_query) {
                echo "<script>alert('Order canceled successfully.');</script>";
            } else {
                echo "<script>alert('Error canceling the order.');</script>";
            }
        } else {
            echo "<script>alert('This order cannot be canceled.');</script>";
        }
    } else {
        echo "<script>alert('Order not found.');</script>";
    }
    echo "<script>window.open('user-profile.php?my_orders','_self');</script>";
}
?>
