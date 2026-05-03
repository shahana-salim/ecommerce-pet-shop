<?php
include('../includes/connect.php');
include('../includes/check-user-status.php');
include('../functions/common-function.php');
session_start();

$total_amount = isset($_GET['total_amount']) ? htmlspecialchars($_GET['total_amount']) : '0';
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
$checkout_id = isset($_GET['checkout_id']) ? intval($_GET['checkout_id']) : null;
$item_id = isset($_GET['item_id']) ? intval($_GET['item_id']) : null; // New parameter
$item_type = isset($_GET['item_type']) ? htmlspecialchars($_GET['item_type']) : null; // New parameter
$quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1; // Default to 1

if ($user_id === null || $checkout_id === null || $item_id === null || $item_type === null) {
    echo "<script>alert('Required parameters are not set.')</script>";
    exit();
}

if (isset($_POST['submit'])) {
    $payment_method = htmlspecialchars($_POST['payment_method']);
    
    // Redirect to the order page with parameters
    header("Location: order2.php?user_id=$user_id&checkout_id=$checkout_id&item_id=$item_id&item_type=$item_type&quantity=$quantity&payment_method=$payment_method&total_amount=$total_amount");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <style>
        /* Your existing styles here */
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
        <p><strong>Total Amount: ₹<?php echo $total_amount;?></strong></p>
        <form action="" method="POST">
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
