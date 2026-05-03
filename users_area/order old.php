<?php
include('../includes/connect.php');
include('../functions/common-function.php');

function generateUniqueOrderNumber($con) {
    do {
        $order_number = mt_rand();
        // Check if the order number already exists in user_orders
        $check_query = "SELECT COUNT(*) FROM `user_orders` WHERE order_number = $order_number";
        $result = mysqli_query($con, $check_query);
        $count = mysqli_fetch_array($result)[0];
    } while ($count > 0); // Repeat until a unique number is found

    return $order_number;
}

if (isset($_GET['user_id']) && isset($_GET['checkout_id']) && isset($_GET['payment_method'])) {
    $user_id = intval($_GET['user_id']);
    $checkout_id = intval($_GET['checkout_id']);
    $payment_method = mysqli_real_escape_string($con, $_GET['payment_method']);

      // Determine payment status based on payment method
      $payment_status = ($payment_method === 'online') ? 'complete' : 'pending';

    // Getting the IP address
    // $get_ip_address = getIPAddress();
    $total_price = 0;
    $order_number = generateUniqueOrderNumber($con);
    $order_status = 'pending';
    $count_products = 0;

    $cart_query_price = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
    $result_cart_price = mysqli_query($con, $cart_query_price);

    // First, insert into user_orders
    $insert_orders = "INSERT INTO `user_orders` (user_id, checkout_id, amount, order_number, total_products, order_date, payment_method, payment_status, order_status)
                      VALUES ($user_id, $checkout_id, $total_price, $order_number, $count_products, NOW(),'$payment_method','$payment_status','$order_status')";
    $result_query = mysqli_query($con, $insert_orders);

    if ($result_query) {
        // Now insert each item into orders_pending
        while ($row_price = mysqli_fetch_array($result_cart_price)) {
            $item_id = $row_price['item_id'];
            $item_type = $row_price['item_type'];
            $quantity = $row_price['quantity']; // Fetch quantity for each item

            // Select the item based on type
            if ($item_type == 'product') {
                $select_item = "SELECT * FROM `products` WHERE product_id='$item_id'";
            } elseif ($item_type == 'pet') {
                $select_item = "SELECT * FROM `pets` WHERE pet_id='$item_id'";
            } else {
                continue; // Skip invalid item types
            }

            $result_item = mysqli_query($con, $select_item);
            if ($result_item && mysqli_num_rows($result_item) > 0) {
                $row_item = mysqli_fetch_array($result_item);

                if ($item_type == 'product') {
                    $price = $row_item['product_price'];
                } elseif ($item_type == 'pet') {
                    $price = $row_item['pet_price'];
                }

                // Update total price and count of products
                $total_price += $price * $quantity; // Include quantity in total price
                $count_products++; // Increment the count of products

                // Insert into orders_pending table
                $insert_pending_orders = "INSERT INTO `orders_pending` (user_id, order_number, item_id, item_type, quantity, order_status)
                                          VALUES ($user_id, $order_number, $item_id, '$item_type', $quantity, 'pending')";
                $result_pending_orders = mysqli_query($con, $insert_pending_orders);

                if (!$result_pending_orders) {
                    echo "<script>alert('Failed to add item to pending orders.');</script>";
                    exit; // Exit if there's an error with inserting into `orders_pending`
                }
            }
        }

        // Update the amount and total_products in user_orders
        $update_order = "UPDATE `user_orders` SET amount = $total_price, total_products = $count_products WHERE order_number = $order_number";
        mysqli_query($con, $update_order);

        // Delete items from cart
        $empty_cart = "DELETE FROM `cart_details` WHERE user_id='$user_id'";
        $result_delete = mysqli_query($con, $empty_cart);

        if ($result_delete) {
            echo "<script>alert('Order placed successfully');</script>";
            echo "<script>window.open('../home-page.php','_self')</script>";
        } else {
            echo "<script>alert('Failed to empty cart.');</script>";
        }
    } else {
        echo "<script>alert('Failed to place order.');</script>";
    }
} else {
    echo "<script>alert('Required data is missing.');</script>";
}
?>
