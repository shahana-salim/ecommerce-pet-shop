<?php
include('../includes/connect.php');

if (isset($_GET['cancel_order'])) {
    $cancel_id = $_GET['cancel_order'];
    
    // Check current order status
    $check_status = "SELECT `order_status` FROM `user_orders` WHERE `order_id` = $cancel_id";
    $result = mysqli_query($con, $check_status);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        if ($row['order_status'] === 'pending' || $row['order_status'] === 'confirmed') {
            // Fetch the items in the order
            $fetch_items = "SELECT * FROM `order_items` WHERE `order_id` = $cancel_id";
            $items_result = mysqli_query($con, $fetch_items);
            
            // Restock each item
            if (mysqli_num_rows($items_result) > 0) {
                while ($item = mysqli_fetch_assoc($items_result)) {
                    $item_id = $item['item_id'];
                    $quantity = $item['quantity'];
                    $item_type = $item['item_type']; // 'pet' or 'product'

                    // Update the stock based on the item type
                    if ($item_type === 'pet') {
                        $update_stock = "UPDATE `pets` SET `stock` = `stock` + $quantity WHERE `pet_id` = $item_id";
                    } elseif ($item_type === 'product') {
                        $update_stock = "UPDATE `products` SET `stock` = `stock` + $quantity WHERE `product_id` = $item_id";
                    }
                    mysqli_query($con, $update_stock); // Execute the stock update
                }
            }

            // Update the order status to "canceled"
            $cancel_status = "UPDATE `user_orders` SET `order_status` = 'canceled' WHERE `order_id` = $cancel_id";
            $result_query = mysqli_query($con, $cancel_status);

            // Confirmation message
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
