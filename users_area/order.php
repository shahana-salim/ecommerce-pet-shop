<?php
include('../includes/connect.php');
include('../functions/common-function.php');

function generateUniqueOrderNumber($con) {
    do {
        $order_number = mt_rand();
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

    $total_price = 0;
    $order_number = generateUniqueOrderNumber($con);
    $order_status = 'pending';
    $count_products = 0;
    
    // Check stock availability before placing the order
    $cart_query = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
    $result_cart = mysqli_query($con, $cart_query);
    $out_of_stock_items = [];

    while ($row = mysqli_fetch_array($result_cart)) {
        $item_id = $row['item_id'];
        $item_type = $row['item_type'];
        $quantity = $row['quantity'];

        // Determine stock availability
        if ($item_type === 'product') {
            $stock_query = "SELECT stock FROM `products` WHERE product_id='$item_id'";
        } elseif ($item_type === 'pet') {
            $stock_query = "SELECT stock FROM `pets` WHERE pet_id='$item_id'";
        } else {
            continue; // Skip invalid item types
        }

        $stock_result = mysqli_query($con, $stock_query);
        if ($stock_result && mysqli_num_rows($stock_result) > 0) {
            $stock_row = mysqli_fetch_array($stock_result);
            if ($stock_row['stock'] < $quantity) {
                $out_of_stock_items[] = $item_id; // Collect out of stock items
            }
        }
    }

    // If there are out of stock items, notify the user and exit
    if (!empty($out_of_stock_items)) {
        echo "<script>alert('The following items are out of stock: " . implode(", ", $out_of_stock_items) . ".');</script>";
        echo "<script>window.open('../home-page.php','_self')</script>";
        exit; // Exit to prevent order placement
    }

    // No out of stock items, proceed with order placement
    $cart_query_price = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
    $result_cart_price = mysqli_query($con, $cart_query_price);

    // Insert into user_orders
    $insert_orders = "INSERT INTO `user_orders` (user_id, checkout_id, amount, order_number, total_products, order_date, payment_method, payment_status, order_status)
                      VALUES ($user_id, $checkout_id, $total_price, $order_number, $count_products, NOW(),'$payment_method','$payment_status','$order_status')";
    $result_query = mysqli_query($con, $insert_orders);

    if ($result_query) {
        $order_id = mysqli_insert_id($con); // Retrieve the auto-generated order_id

        // Inside the while loop for processing cart items
        while ($row_price = mysqli_fetch_array($result_cart_price)) {
            $item_id = $row_price['item_id'];
            $item_type = $row_price['item_type'];
            $quantity = $row_price['quantity']; // Fetch quantity for each item

            // Select the item based on type
            if ($item_type == 'product') {
            // Select the item based on type
            $select_item = "SELECT product_title, product_price, product_image, product_description FROM `products` WHERE product_id='$item_id'";
            } elseif ($item_type == 'pet') {
                $select_item = "SELECT pet_title, pet_price, pet_image, pet_description FROM `pets` WHERE pet_id='$item_id'";
            } else {
                continue; // Skip invalid item types
            }

            $result_item = mysqli_query($con, $select_item);
            if ($result_item && mysqli_num_rows($result_item) > 0) {
                $row_item = mysqli_fetch_array($result_item);

                if ($item_type == 'product') {
                    $price = $row_item['product_price'];
                    $item_title = $row_item['product_title'];
                    $item_image = $row_item['product_image'];
                     $item_description = $row_item['product_description'];
                    // $item_price = $row_item['product_price'];
                    // Update stock for products
                    $update_stock_query = "UPDATE `products` SET stock = stock - $quantity WHERE product_id='$item_id' AND stock >= $quantity";
                    mysqli_query($con, $update_stock_query);
                } elseif ($item_type == 'pet') {
                    $price = $row_item['pet_price'];
                    $item_title = $row_item['pet_title'];
                    $item_image = $row_item['pet_image'];
                    $item_description = $row_item['pet_description'];
                    // $item_price = $row_item['pet_price'];
                    // Update stock for pets
                    $update_stock_query = "UPDATE `pets` SET stock = stock - $quantity WHERE pet_id='$item_id' AND stock >= $quantity";
                    mysqli_query($con, $update_stock_query);
                }

                // Update total price and count of products
                $total_price += $price * $quantity; // Include quantity in total price
                $count_products++; // Increment the count of products

                // Insert into order_items table
                $insert_pending_orders = "INSERT INTO `order_items` (user_id, order_id, item_id, item_type,item_title,item_image,item_description,item_price, quantity)
                                          VALUES ($user_id, $order_id, $item_id, '$item_type','$item_title','$item_image','$item_description','$price', $quantity)";
                $result_pending_orders = mysqli_query($con, $insert_pending_orders);

                if (!$result_pending_orders) {
                    echo "<script>alert('Failed to add item to pending orders.');</script>";
                    exit; // Exit if there's an error with inserting into `orders_pending`
                }
            }
        }

        // Update the amount and total_products in user_orders
        $update_order = "UPDATE `user_orders` SET amount = $total_price, total_products = $count_products WHERE order_id = $order_id";
        mysqli_query($con, $update_order);

        // Delete items from cart
        $empty_cart = "DELETE FROM `cart_details` WHERE user_id='$user_id'";
        $result_delete = mysqli_query($con, $empty_cart);

        if ($result_delete) {
            echo "<script>alert('Order placed successfully');</script>";
            // echo "<script>window.open('../home-page.php','_self')</script>";
            echo "<script>window.open('view-order.php?order_id=$order_id&checkout_id=$checkout_id', '_self');</script>";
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
