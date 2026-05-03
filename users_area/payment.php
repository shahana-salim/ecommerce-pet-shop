<?php
include('../includes/connect.php');
include('../includes/check-user-status.php');
include('../functions/common-function.php');
session_start();

$total_amount = isset($_GET['total_amount']) ? htmlspecialchars($_GET['total_amount']) : '0';
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
$checkout_id = isset($_GET['checkout_id']) ? intval($_GET['checkout_id']) : null;

if ($user_id === null || $checkout_id === null) {
    echo "<script>alert('User ID or Checkout ID is not set.')</script>";
    exit();
}

if (isset($_POST['submit'])) {
    $payment_method = htmlspecialchars($_POST['payment_method']);
        header("Location: order.php?user_id=$user_id&checkout_id=$checkout_id&payment_method=$payment_method");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .checkout-container {
            max-width: 600px;
            width: 100%;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            box-sizing: border-box;
        }
        .checkout-container h1 {
            font-size: 28px;
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .checkout-container h2 {
            font-size: 23px;
            color: #333;
            margin-bottom: 30px;
            border-bottom: 2px solid #007BFF;
            padding-bottom: 10px;
            text-align: center;
        }
        .payment-option {
            margin-bottom: 20px;
        }
        .payment-option input {
            margin-right: 10px;
        }
        .submit-button {
            margin-top:15px;
            display: inline-block;
            width: 95%;
            padding: 15px;
            background-color: #007BFF;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
            border: none; /* Removes default border */
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3); /* Add shadow for better appearance */
        }
        .submit-button:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }
        .submit-button:active {
            background-color: #004494;
        }
    </style>
</head>
<body>
 
    <div class="checkout-container">
        <h1>PetsWorld</h1>
        <h2>Payment Page</h2>
        <p><strong>Total Amount: ₹<?php echo $total_amount; ?></strong></p>
        <form action="" method="POST">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
            <input type="hidden" name="checkout_id" value="<?php echo htmlspecialchars($checkout_id); ?>">
            <input type="hidden" name="total_amount" value="<?php echo htmlspecialchars($total_amount); ?>">
            
            <div class="payment-option">
                <input type="radio" id="pay-online" name="payment_method" value="online" checked>
                <label for="pay-online">Pay Online</label>
            </div>
            <div class="payment-option">
                <input type="radio" id="cash-on-delivery" name="payment_method" value="cash on delivery">
                <label for="cash-on-delivery">Cash on Delivery</label>
            </div>
            
            <button type="submit" name="submit" class="submit-button">Submit Payment</button>
        </form>
    </div>
</body>
</html>
