<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link rel="stylesheet" href="my-orders.css">
</head>
<script type="text/javascript">
        function confirmDelete() {
            return confirm("Are you sure you want to cancel this order?");
        }
    </script>
<body>
    <?php 
    include('../includes/connect.php');
    // session_start();
    include('../includes/check-user-status.php');
    $user_email=$_SESSION['user_email'];
    $get_user="select * from `user_table` where user_email='$user_email'";
    $result=mysqli_query($con,$get_user);
    $row_fetch=mysqli_fetch_assoc($result);
    $user_id=$row_fetch['user_id'];

    ?>
   <div class="orders-container">
        <h1 class="orders-heading">My Orders</h1>
        <?php
         $get_order_details="select * from `user_orders` where user_id=$user_id";
         $result_orders=mysqli_query($con,$get_order_details);
         if(mysqli_num_rows($result_orders) > 0) {
            ?>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>SI No</th>
                    <th>Order Number</th>
                    <th>Total Orders</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>payment Mode</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $number=1;
            // $get_order_details="select * from `user_orders` where user_id=$user_id";
            // $result_orders=mysqli_query($con,$get_order_details);
            while($row_orders=mysqli_fetch_assoc($result_orders)){
                $order_id=$row_orders['order_id'];
                $checkout_id=$row_orders['checkout_id'];
                $amount=$row_orders['amount'];
                $order_number=$row_orders['order_number'];
                $total_products=$row_orders['total_products'];
                $order_date=$row_orders['order_date'];
                $payment_method=$row_orders['payment_method'];
                $order_status=$row_orders['order_status'];
                echo " <tr>
                    <td>$number</td>
                    <td>$order_number</td>
                    <td>$total_products</td>
                    <td>$amount</td>
                    <td>$order_date</td>
                    <td>$payment_method</td>
                    <td>$order_status</td>
                    <td>";
     
                    echo "<a href='view-order.php?order_id=$order_id&checkout_id=$checkout_id' class='edit'>View Order</a><br><br>";

                    if ($order_status === 'pending' || $order_status === 'confirmed') {
                    echo "<a href='order-cancel.php?cancel_order=$order_id' onclick='return confirmDelete();' class='edit'>Cancel order</a>";
                    }
                    echo "</td>
                </tr>";
                $number++;
            }
               ?>
            </tbody>
        </table>
        <?php
        }
        else{
            echo "<h3 style='text-align: center;margin-top:30px;'>No orders found</h3>";
        }
        ?>
    </div>
</body>
</html>
