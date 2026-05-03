
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Address</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        
        .main-container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .address-info {
            margin-top: 20px;
        }

        .address-info p {
            font-size: 16px;
            color: #555;
            line-height: 1.6;
        }

        .label {
            font-weight: bold;
            color: #000;
        }

        .back-btn {
            display: inline-block;
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .back-btn:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="main-container">
    
        <h1>Shipping Address</h1>

        <?php
        include('../includes/connect.php');
        include('../includes/check-user-status.php');
        if (isset($_GET['checkout_id'])) {
            $checkout_id = intval($_GET['checkout_id']);

            $query = "SELECT * FROM `checkout_details` WHERE checkout_id = $checkout_id";
            $result = mysqli_query($con, $query);

            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);

                echo "<div class='address-info'>
                        <p><span class='label'>Name:</span> " . $row['name'] . "</p>
                        <p><span class='label'>Email:</span> " . $row['email'] . "</p>
                        <p><span class='label'>Mobile:</span> " . $row['mobile'] . "</p>
                        <p><span class='label'>Address:</span> " . $row['address'] . "</p>
                        <p><span class='label'>City:</span> " . $row['city'] . "</p>
                        <p><span class='label'>State:</span> " . $row['state'] . "</p>
                        <p><span class='label'>Postal Code:</span> " . $row['postal_code'] . "</p>
                      </div>";
            } else {
                echo "<p>No address details found for this checkout ID.</p>";
            }
        } else {
            echo "<p>Invalid checkout ID.</p>";
        }
        ?>

        <a href="user-profile.php?my_orders" class="back-btn">Back to Orders</a>
    </div>
</body>
</html>

