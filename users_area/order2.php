<?php
include('../includes/connect.php');
include('../functions/common-function.php');

// Function to generate a unique order number
function generateUniqueOrderNumber($con) {
    do {
        $order_number = mt_rand();
        $check_query = "SELECT COUNT(*) FROM `user_orders` WHERE order_number = $order_number";
        $result = mysqli_query($con, $check_query);
        $count = mysqli_fetch_array($result)[0];
    } while ($count > 0);

    return $order_number;
}

// Check if required GET parameters are set
if (isset($_GET['user_id']) && isset($_GET['checkout_id']) && isset($_GET['item_id']) && isset($_GET['item_type']) && isset($_GET['quantity']) && isset($_GET['payment_method'])) {
    $user_id = intval($_GET['user_id']);
    $checkout_id = intval($_GET['checkout_id']);
    $item_id = intval($_GET['item_id']);
    $item_type = mysqli_real_escape_string($con, $_GET['item_type']);
    $quantity = intval($_GET['quantity']);
    $payment_method = mysqli_real_escape_string($con, $_GET['payment_method']);
    $payment_status = ($payment_method === 'online') ? 'complete' : 'pending';
    $total_price = 0;
    $order_number = generateUniqueOrderNumber($con);
    $order_status = 'pending';
    $count_products = 1; // Since it's a "Buy Now", we are purchasing one product

    // Select item based on type
    if ($item_type == 'product') {
        $select_item = "SELECT * FROM `products` WHERE product_id='$item_id'";
    } elseif ($item_type == 'pet') {
        $select_item = "SELECT * FROM `pets` WHERE pet_id='$item_id'";
    } else {
        echo "<script>alert('Invalid item type.');</script>";
        exit();
    }

    $result_item = mysqli_query($con, $select_item);
    if ($result_item && mysqli_num_rows($result_item) > 0) {
        $row_item = mysqli_fetch_array($result_item);
        $price = ($item_type == 'product') ? $row_item['product_price'] : $row_item['pet_price'];
        $item_title = mysqli_real_escape_string($con, ($item_type == 'product') ? $row_item['product_title'] : $row_item['pet_title']);
        $item_image = mysqli_real_escape_string($con, ($item_type == 'product') ? $row_item['product_image'] : $row_item['pet_image']);
        $item_description = mysqli_real_escape_string($con, ($item_type == 'product') ? $row_item['product_description'] : $row_item['pet_description']);
       

        // Calculate total price
        // Calculate total price
        $total_price = $price * $quantity;

        // Now, insert into user_orders with calculated amount and total products
        $insert_orders = "INSERT INTO `user_orders` (user_id, checkout_id, amount, order_number, total_products, order_date, payment_method, payment_status, order_status)
                          VALUES ($user_id, $checkout_id, $total_price, $order_number, $count_products, NOW(), '$payment_method', '$payment_status', '$order_status')";
        $result_query = mysqli_query($con, $insert_orders);
       
        // Check if user_orders insertion was successful
        if (!$result_query) {
            echo "<script>alert('Failed to insert into user_orders: " . mysqli_error($con) . "');</script>";
            exit();
        }
        $order_id = mysqli_insert_id($con); // Retrieve the auto-generated order_id

        // Insert into orders_pending
        $insert_pending_orders = "INSERT INTO `order_items` (user_id, order_id, item_id, item_type, item_title, item_image, item_description,item_price, quantity)
                                  VALUES ($user_id, $order_id, $item_id, '$item_type', '$item_title', '$item_image', '$item_description',$price, $quantity)";
        $result_pending = mysqli_query($con, $insert_pending_orders);

        // Check if pending order insertion was successful
        if (!$result_pending) {
            echo "<script>alert('Failed to insert into order_items: " . mysqli_error($con) . "');</script>";
            exit();
        }

        // Deduct the stock
        if ($item_type == 'product') {
            $update_stock = "UPDATE `products` SET stock = stock - $quantity WHERE product_id = $item_id";
        } elseif ($item_type == 'pet') {
            $update_stock = "UPDATE `pets` SET stock = stock - $quantity WHERE pet_id = $item_id";
        }

        // Execute stock update query
        if (!mysqli_query($con, $update_stock)) {
            echo "<script>alert('Failed to update stock: " . mysqli_error($con) . "');</script>";
            exit();
        }

        echo "<script>alert('Order placed successfully');</script>";
        // echo "<script>window.open('../home-page.php','_self');</script>";
        echo "<script>window.open('view-order.php?order_id=$order_id&checkout_id=$checkout_id', '_self');</script>";
    } else {
        echo "<script>alert('Failed to fetch item details for item ID $item_id: " . mysqli_error($con) . "');</script>";
        exit();
    }
} else {
    echo "<script>alert('Required data is missing.');</script>";
}
?>
