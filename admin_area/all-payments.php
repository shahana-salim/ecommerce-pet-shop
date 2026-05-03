<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Payments</title>
    <link rel="stylesheet" href="view-product.css">
</head>
<style>
    .no-orders{
        text-align:center;
    }
</style>
<body>
    <div class="container">
        <header class="sidebar-header">
        <a href="admin-panel.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
                </a>
            <h1>All Payments</h1>
        </header>
        <main>
            <?php
                include('../includes/connect.php');
                 $get_orders="select * from `user_orders`";
                 $result=mysqli_query($con,$get_orders);
                 $row_count=mysqli_num_rows($result);
                 if($row_count==0){
                    echo "<h2 class='no-orders'>No payments yet</h2>";
                 }
                 else{
                     echo "<table>
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>Order Number</th>
                        <th>Amount</th>
                        <th>Order Date</th>
                        <th>Payment Method</th>
                        <th>Payment Status</th>
                    </tr>
                </thead>";
                $number=0;
                while($row_data=mysqli_fetch_assoc($result)){
                    $order_id=$row_data['order_id'];
                    $user_id=$row_data['user_id'];
                    $checkout_id=$row_data['checkout_id'];
                    $amount=$row_data['amount'];
                    $order_number=$row_data['order_number'];
                    $order_date=$row_data['order_date'];
                    $payment_method=$row_data['payment_method'];
                    $payment_status=$row_data['payment_status'];
                    $number++;
                    echo"<tr>
                         <td>$number</td>
                         <td>$order_number</td>
                         <td>$amount</td>
                         <td>$order_date</td>
                         <td>$payment_method</td>
                         <td>$payment_status</td>
                    </tr>";
                }
            }
            ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
