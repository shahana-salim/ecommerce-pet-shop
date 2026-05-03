<?php
include('../includes/connect.php');
if(isset($_GET['order_id'])){
    $cancel_id = $_GET['order_id'];
    $fetch_items = "SELECT * FROM `order_items` WHERE `order_id` = $cancel_id";
    $items_result = mysqli_query($con, $fetch_items);
    
    // Check if items exist in the order
    if (mysqli_num_rows($items_result) > 0) {
        // Loop through each item and update the stock
        while ($row = mysqli_fetch_assoc($items_result)) {
            $item_id = $row['item_id'];
            $quantity = $row['quantity'];
            $item_type = $row['item_type']; // 'pet' or 'product'
            
            // Update stock based on item type
            if ($item_type == 'pet') {
                $update_stock = "UPDATE `pets` SET `stock` = `stock` + $quantity WHERE `pet_id` = $item_id";
            } elseif ($item_type == 'product') {
                $update_stock = "UPDATE `products` SET `stock` = `stock` + $quantity WHERE `product_id` = $item_id";
            }
            mysqli_query($con, $update_stock); // Execute stock update
        }
    }

    // Now update the order status to "canceled"
    $cancel_status = "UPDATE `user_orders` SET `order_status` = 'canceled' WHERE `order_id` = $cancel_id";
    $result_order = mysqli_query($con, $cancel_status);
    
    // Confirm the cancellation
    if ($result_order) {
        echo "<script>alert('Order canceled and items restocked successfully');</script>";
        echo "<script>window.open('all-orders.php', '_self');</script>";
    } else {
        echo "<script>alert('Failed to cancel the order');</script>";
    }
}
?>
