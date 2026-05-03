<?php
include('../includes/connect.php');
session_start();
include('../includes/check-user-status.php');
include('../functions/common-function.php');

// Retrieve user ID from session or URL
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : (isset($_POST['user_id']) ? intval($_POST['user_id']) : null);

if ($user_id === null) {
    echo "<script>alert('User ID is not set.')</script>";
    exit();
}

// Retrieve user information if logged in
$user_name = '';
$user_email = '';
if (isset($_SESSION['user_email'])) {
    $user_email = $_SESSION['user_email'];
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$user_email'";
    $result_query = mysqli_query($con, $select_query);
    if ($row_fetch = mysqli_fetch_assoc($result_query)) {
        $user_id = $row_fetch['user_id'];
        $user_name = $row_fetch['user_name'];
    }
}

// Initialize total amount
$total = 0;

// Retrieve item details passed via GET
if (isset($_GET['item_id']) && isset($_GET['item_type']) && isset($_GET['quantity'])) {
    $item_id = intval($_GET['item_id']);
    $item_type = $_GET['item_type'];
    $quantity = isset($_GET['quantity']) ? intval($_GET['quantity']) : 1; // Default to 1 if not set

    if ($quantity <= 0) {
        $quantity = 1; // Ensure quantity is at least 1
    }

    if ($item_type === 'product') {
        $select_query = "SELECT * FROM `products` WHERE product_id='$item_id'";
        $item_result = mysqli_query($con, $select_query);
        if ($item_row = mysqli_fetch_assoc($item_result)) {
            $item_price = $item_row['product_price'];
            $total += $item_price * $quantity;
        }
    } else if ($item_type === 'pet') {
        $select_query = "SELECT * FROM `pets` WHERE pet_id='$item_id'";
        $item_result = mysqli_query($con, $select_query);
        if ($item_row = mysqli_fetch_assoc($item_result)) {
            $item_price = $item_row['pet_price'];
            $total += $item_price * $quantity;
        }
    }
}

if (isset($_POST['submit'])) {
    // Process the form submission
    $email = $_POST['email'];
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $state = $_POST['state'];
    $postal_code = $_POST['postal-code'];

    if (empty($email) || empty($name) || empty($mobile) || empty($address) || empty($city) || empty($state) || empty($postal_code)) {
        echo "<script>alert('Please fill all the fields.')</script>";
        exit();
    } else {
        $check_user_query = "SELECT user_id FROM `user_table` WHERE user_id = '$user_id'";
        $check_user_result = mysqli_query($con, $check_user_query);

        if (mysqli_num_rows($check_user_result) > 0) {
            $insert_products = "INSERT INTO `checkout_details` (user_id, email, name, mobile, address, city, state, postal_code)
                                VALUES ('$user_id', '$email', '$name', '$mobile', '$address', '$city', '$state', '$postal_code')";
            $result_query = mysqli_query($con, $insert_products);

            if ($result_query) {
                // Get the last inserted ID
                $checkout_id = mysqli_insert_id($con);
                header("Location: payment2.php?user_id=$user_id&checkout_id=$checkout_id&total_amount=$total&item_id=$item_id&item_type=$item_type&quantity=$quantity");

                exit();
            } else {
                echo "<script>alert('Failed to insert checkout details.');</script>";
            }
        } else {
            echo "<script>alert('Invalid user ID.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <style>
        /* Your CSS styles here */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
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
        }
        .checkout-container h3 {
            margin-bottom: 30px;
            font-size: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 14px;
            color: #555;
            margin-bottom: 8px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }
        .form-group input:focus, .form-group select:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
        }
        .continue-button {
            display: inline-block;
            width: 100%;
            padding: 15px;
            background-color: #007BFF;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
            border: none;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }
        .continue-button:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }
        .continue-button:active {
            background-color: #004494;
        }
        .login-link {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-link a {
            color: #007BFF;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .error-message {
            color: red;
            display: none; /* Initially hidden */
        }
    </style>
</head>
<body>
    <div class="checkout-container">
        <h1>PetsWorld</h1>
        <h2>Checkout</h2>
        <form id="checkout-form" action="" method="post">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
            <input type="hidden" name="total" value="<?php echo htmlspecialchars($total); ?>">

            <h3>Customer Details</h3>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user_email); ?>" readonly required>
            </div>
            <div class="form-group">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user_name); ?>" readonly required>
            </div>
            <div class="form-group">
                <label for="mobile">Mobile:</label>
                <input type="tel" id="mobile" name="mobile" required>
                <span id="mobile-error" class="error-message">Please enter a valid 10-digit mobile number.</span>
            </div>

            <h3>Delivery Details</h3>
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="city">City:</label>
                <input type="text" id="city" name="city" required>
            </div>
            <div class="form-group">
                <label for="state">State:</label>
                <select id="state" name="state" required>
                    <option value="">Select State</option>
                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                    <option value="Assam">Assam</option>
                    <option value="Bihar">Bihar</option>
                    <option value="Chhattisgarh">Chhattisgarh</option>
                    <option value="Goa">Goa</option>
                    <option value="Gujarat">Gujarat</option>
                    <option value="Haryana">Haryana</option>
                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                    <option value="Jharkhand">Jharkhand</option>
                    <option value="Karnataka">Karnataka</option>
                    <option value="Kerala">Kerala</option>
                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                    <option value="Maharashtra">Maharashtra</option>
                    <option value="Manipur">Manipur</option>
                    <option value="Meghalaya">Meghalaya</option>
                    <option value="Mizoram">Mizoram</option>
                    <option value="Nagaland">Nagaland</option>
                    <option value="Odisha">Odisha</option>
                    <option value="Punjab">Punjab</option>
                    <option value="Rajasthan">Rajasthan</option>
                    <option value="Sikkim">Sikkim</option>
                    <option value="Tamil Nadu">Tamil Nadu</option>
                    <option value="Telangana">Telangana</option>
                    <option value="Tripura">Tripura</option>
                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                    <option value="Uttarakhand">Uttarakhand</option>
                    <option value="West Bengal">West Bengal</option>
                </select>
            </div>
            <div class="form-group">
                <label for="postal-code">Postal Code:</label>
                <input type="text" id="postal-code" name="postal-code" required>
                <span id="postal-error" class="error-message">Please enter a valid 6-digit postal code.</span>
            </div>

            <div class="form-group">
                <button type="submit" name="submit" class="continue-button">Continue</button>
            </div>
        </form>
    </div>
    <script>
        // Function to validate the mobile number and postal code
        document.getElementById('checkout-form').addEventListener('submit', function(event) {
            // Get the values of mobile and postal code
            const mobile = document.getElementById('mobile').value;
            const postalCode = document.getElementById('postal-code').value;

            // Initialize error flag
            let hasError = false;

            // Validate the mobile number
            if (mobile.length !== 10 || isNaN(mobile)) {
                document.getElementById('mobile-error').style.display = 'block'; // Show error message
                hasError = true;
            } else {
                document.getElementById('mobile-error').style.display = 'none'; // Hide error message
            }

            // Validate the postal code
            if (postalCode.length !== 6 || isNaN(postalCode)) {
                document.getElementById('postal-error').style.display = 'block'; // Show error message
                hasError = true;
            } else {
                document.getElementById('postal-error').style.display = 'none'; // Hide error message
            }

            // If there's an error, prevent form submission
            if (hasError) {
                event.preventDefault(); // Stops form from submitting
            }
        });
    </script>
</body>
</html>
