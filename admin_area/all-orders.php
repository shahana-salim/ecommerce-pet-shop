<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All orders</title>
    <link rel="stylesheet" href="view-product.css">
    <script type="text/javascript">
        function confirmDelete() {
            return confirm("Are you sure you want to cancel this order?");
        }
    </script>
    <style>
    .no-orders {
        margin-top: 50px;
        text-align: center;
    }
    
     .edit-status {
        display: inline-block;
        margin-bottom: 14px; 
    }

    select {
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        margin-right: 10px; 
    }

    input[type="submit"] {
        background-color: #28a745; 
        color: white; 
        padding: 5px 10px; 
        border: none; 
        border-radius: 4px;
        cursor: pointer; 
        transition: background-color 0.3s; 
    }

    input[type="submit"]:hover {
        background-color: #218838; 
    }
    .text{
        font-size:14px;
    }
    .view-address{
    background-color: #007bff;
    color: #fff;
    margin-top: 10px;
    text-align: center;
    }
    .view-address:hover{
        background-color: #0056b3;
    }
    /* Disable the cancel button */
    a.disabled {
       pointer-events: none;  
    }

</style>
</head>
<body>
    <div class="container">
        <header class="sidebar-header">
            <a href="admin-panel.php" class="sidebar-icon">
            <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
            </a>
            <h1>All Orders</h1>
        </header>
        <main>
            <?php
            include('../includes/connect.php');
            $get_orders = "SELECT * FROM `user_orders`";
            $result = mysqli_query($con, $get_orders);
            $row_count = mysqli_num_rows($result);

            if ($row_count == 0) {
                echo "<h2 class='no-orders'>No orders yet</h2>";
            } else {
                echo "<table>
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>Order Number</th>
                        <th>Amount</th>
                        <th>Total Orders</th>
                        <th>Order Date</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";
                $number = 0;
                while ($row_data = mysqli_fetch_assoc($result)) {
                    $order_id = $row_data['order_id'];
                    $checkout_id=$row_data['checkout_id'];
                    $order_number = $row_data['order_number'];
                    $amount = $row_data['amount'];
                    $total_products = $row_data['total_products'];
                    $order_date = $row_data['order_date'];
                    $payment_method = $row_data['payment_method'];
                    $order_status = $row_data['order_status'];
                    $number++;

                    $cancel_class = ($order_status == 'canceled') ? 'disabled' : '';
        
                    // Update payment status to completed if the order is delivered
                    if ($order_status == 'delivered') {
                        $update_payment_status = "UPDATE `user_orders` SET `payment_status` = 'complete' WHERE `order_id` = $order_id";
                        mysqli_query($con, $update_payment_status);
                    }
                    echo "<tr>
                    <td>$number</td>
                    <td>$order_number</td>
                    <td>$amount</td>
                    <td>$total_products</td>
                    <td>$order_date</td>
                    <td>$payment_method</td>
                    <td>$order_status</td>
                    <td>
                        <form method='POST' action='update-status.php' class='edit-status'>
                            <input type='hidden' name='order_id' value='$order_id'>
                            <label class='text' for='status-$order_id'>Edit Status:</label>
                            <select name='status' " . ($order_status === 'canceled' ? 'disabled' : '') . ">";
                            
                            // Define the order of statuses
                            $statuses = ['pending','confirmed', 'shipped', 'delivered'];
                            
                            // Filter out previous statuses based on the current status
                            foreach ($statuses as $status) {
                                if (array_search($status, $statuses) >= array_search($order_status, $statuses)) {
                                    echo "<option value='$status'" . ($order_status == $status ? ' selected' : '') . ">" . ucfirst($status) . "</option>";
                                }
                            }
                
                echo "</select>
                            <input type='submit' value='Update'>
                        </form>
                        <a href='view-order-items.php?order_id=$order_id' class='edit'>View items</a>
                        <a href='cancel-order.php?order_id=$order_id' onclick='return confirmDelete();' class='delete $cancel_class'>Cancel</a>
                        <a href='view-address.php?checkout_id=$checkout_id' class='view-address'>View Address</a>
                    </td>
                </tr>";
                
                }
                echo "</tbody></table>";
            }
            ?>
        </main>
    </div>
</body>
</html>
