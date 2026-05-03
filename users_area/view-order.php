<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link rel="stylesheet" href="../admin_area/view-product.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        
        .main-container {
            max-width: 900px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: black;
        }
        h2 {
        font-size: 20px; 
        font-weight: bold;  
        margin-bottom: 10px; 
        }

        .address-info {
            margin-bottom: 20px;
        }

        .address-info p, .table-container table {
            font-size: 16px;
            color: black;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
            color: #000;
        }

        .table-container {
            margin-top: 20px;
        }

       
        .back-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <header class="sidebar-header">
            <a href="user-profile.php?my_orders" class="sidebar-icon">
                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                </svg>
            </a>
            <h1>Order Details</h1>
        </header>

        <?php
        include('../includes/connect.php');
        session_start();
        include('../includes/check-user-status.php');
        $order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : null;
$checkout_id = isset($_GET['checkout_id']) ? intval($_GET['checkout_id']) : null;

// Fetching Order Summary
if ($order_id) {
    $order_query = "SELECT order_number, payment_method, amount FROM `user_orders` WHERE order_id = $order_id";
    $order_result = mysqli_query($con, $order_query);

    if ($order_result && mysqli_num_rows($order_result) > 0) {
        $order_data = mysqli_fetch_assoc($order_result);

        // Display order details
        echo "<div>
                <p><span class='label'>Order Number:</span> " . htmlspecialchars($order_data['order_number']) . "</p>
                <p><span class='label'>Payment Method:</span> " . htmlspecialchars($order_data['payment_method']) . "</p>
                <p><span class='label'>Total Amount:</span> ₹" . number_format($order_data['amount'],2 ) . "</p>
              </div>";
    } else {
        echo "<p>No order details found for this order ID.</p>";
    }
} else {
    echo "<p>Invalid order ID.</p>";
}


        // Fetching Shipping Address
        if (isset($_GET['checkout_id'])) {
            $checkout_id = intval($_GET['checkout_id']);
            $query = "SELECT * FROM `checkout_details` WHERE checkout_id = $checkout_id";
            $result = mysqli_query($con, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                echo "<div class='address-info'>
        <h2>Shipping Address</h2>
        <p>" . htmlspecialchars($row['name']) . "</p>
        <p>" . htmlspecialchars($row['email']) . "</p>
        <p>" . htmlspecialchars($row['address']) . ", " . htmlspecialchars($row['city']) . ", " . htmlspecialchars($row['state']) . " -" . htmlspecialchars($row['postal_code']) . "</p>
        <p>" . htmlspecialchars($row['mobile']) . "</p>
      </div>";

        
            } else {
                echo "<p>No address details found for this checkout ID.</p>";
            }
        } else {
            echo "<p>Invalid checkout ID.</p>";
        }

        // Fetching Ordered Items
        if (isset($_GET['order_id'])) {
            $order_id = intval($_GET['order_id']);
            $get_orders = "SELECT * FROM `order_items` WHERE order_id = $order_id";
            $result = mysqli_query($con, $get_orders);
            $number = 0;

            if ($result && mysqli_num_rows($result) > 0) {
                echo "<div class='table-container'>
                        <h2>Ordered Items</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>SI No</th>
                                    <th>Item Title</th>
                                    <th>Item Image</th>
                                    <th>Item Description</th>
                                    <th>Amount</th>
                                    <th>Quantity</th>
                                </tr>
                            </thead>
                            <tbody>";

                while ($row = mysqli_fetch_assoc($result)) {
                    $number++;
                    $item_title = htmlspecialchars($row['item_title']);
                    $item_description = nl2br(htmlspecialchars($row['item_description']));
                    $item_image = htmlspecialchars($row['item_image']);
                    $item_price = floatval($row['item_price']);
                    $quantity = intval($row['quantity']);
                    $total_amount = $item_price * $quantity;

                    echo "<tr>
                            <td>$number</td>
                            <td>$item_title</td>
                            <td><img src='../images/$item_image' alt='$item_title' style='max-width: 100px;'></td>
                            <td>$item_description</td>
                            <td>" . number_format($total_amount, 2) . "</td>
                            <td>$quantity</td>
                          </tr>";
                }
                
                echo "</tbody>
                      </table>
                      </div>";
            } else {
                echo "<p>No items found for this order.</p>";
            }
        } else {
            echo "<p>Invalid order ID.</p>";
        }
        ?>
    </div>
</body>
</html>
