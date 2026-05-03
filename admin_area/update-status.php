<?php
include('../includes/connect.php');

if (isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = mysqli_real_escape_string($con, $_POST['order_id']);
    $new_status = mysqli_real_escape_string($con, $_POST['status']);

    // Update query
    $update_order_status = "UPDATE user_orders 
                             SET order_status = '$new_status' 
                             WHERE order_id = '$order_id'";

    $result = mysqli_query($con, $update_order_status);

    if ($result) {
        echo "<script>alert('Order status updated successfully.'); window.location.href='all-orders.php';</script>";
    } else {
        echo "<script>alert('Failed to update order status.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Required fields are missing.'); window.history.back();</script>";
}
?>
