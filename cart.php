<?php
session_start();
include('includes/connect.php');
include('functions/common-function.php');
cart();

$user_id=null;
if (isset($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$email'";
    $result = mysqli_query($con, $select_query);
    // $user_data = mysqli_fetch_assoc($result);
    // $user_id=$user_data['user_id'];


    if ($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);
        $user_id = $user_data['user_id'];

    // Check if the user is blocked
    if ($user_data['status'] === 'blocked') {
        // Log out the user
        session_unset();
        session_destroy();
        echo "<script>alert('Your account has been blocked. Please contact support.');
         window.location.href='./users_area/user_login.php';</script>";
        exit();
    }
}
}
else {
    // Redirect to login if not logged in
    echo "<script>alert('You need to be logged in to view the cart.');
     window.location.href='./users_area/user_login.php';</script>";
    exit();
}




// Function to remove cart item
function removeCartItem($con, $user_id, $item_id, $item_type) {
    $item_id = mysqli_real_escape_string($con, $item_id);
    // $ip = mysqli_real_escape_string($con, $ip);
    $item_type = mysqli_real_escape_string($con, $item_type);

    $delete_query = "DELETE FROM `cart_details` WHERE user_id = $user_id AND item_id = '$item_id' AND item_type = '$item_type'";
    mysqli_query($con, $delete_query);
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle item removal
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'remove_') === 0) {
            $item_data = str_replace('remove_', '', $key);
            list($item_id, $item_type) = explode('_', $item_data);
            removeCartItem($con, $user_id, $item_id, $item_type);
        }
    }

    // Handle quantity updates
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'quantity_') === 0) {
            $item_data = str_replace('quantity_', '', $key);
            list($item_id, $item_type) = explode('_', $item_data);
            $new_quantity = intval($value);
            if ($new_quantity > 0) {
                updateCartItem($con, $user_id, $item_id, $item_type, $new_quantity);
            }
        }
    }

    // Redirect to refresh the page and display messages
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

function updateCartItem($con, $user_id, $item_id, $item_type, $new_quantity) {
    $item_id = mysqli_real_escape_string($con, $item_id);
    $new_quantity = intval($new_quantity);

    // Fetch the available stock based on item type
    if ($item_type === 'product') {
        $stock_query = "SELECT stock FROM `products` WHERE product_id='$item_id'";
    } elseif ($item_type === 'pet') {
        $stock_query = "SELECT stock FROM `pets` WHERE pet_id='$item_id'";
    } else {
        // Unknown item type; optionally handle error
        return;
    }

    $stock_result = mysqli_query($con, $stock_query);
    if ($stock_result && mysqli_num_rows($stock_result) > 0) {
        $stock_row = mysqli_fetch_assoc($stock_result);
        $available_stock = $stock_row['stock'];
        
        if ($available_stock === 0) {
            // Notify user and set quantity to 0
            $_SESSION['message'] = "The item is out of stock. Quantity has been adjusted to 0.";
            $new_quantity = 0;
        } elseif ($new_quantity > $available_stock) {
            // Notify user about stock limit
            $_SESSION['message'] = "Only $available_stock units of this item are available. Quantity has been adjusted.";
            $new_quantity = $available_stock;
        }

        if ($new_quantity >= 0) {
            $update_query = "UPDATE `cart_details` SET quantity = $new_quantity WHERE user_id = $user_id AND item_id = '$item_id' AND item_type = '$item_type'";
            mysqli_query($con, $update_query);
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="cart.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>



/* Body and Container */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    
}

.container {
    width: 80%;
    margin: 0 auto;
}

/* Header */
header {
    background-color: rgba(0, 0, 0, 0.5);
    color: #fff;
    padding: 8px 0;
    position:absolute;
    width: 100%;
    top: 0;
    left: 0;
    z-index: 1000;
}

header h1 {
    display: inline;
    margin-left: 15px;
    
}
.header-content{
    display: flex;
    justify-content: space-between;
    align-items: center;
}
nav ul {
    list-style: none;
    display: flex;
    margin: 0;
}

nav ul li {
    display: inline;
    margin: 0 15px;
}

nav ul li a {
    color: #fff;
    text-decoration: none;
    display: inline;
}

.icons {
    float: right;
    display: flex;
    align-items: center;
}

.icon {
    margin-left: 20px;
}

.icon img {
    width: 24px;
    height: 24px;
}

.search-container {
    position: relative;
}

.search-container input {
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
}



        .empty-cart-message {
            text-align: center;
            margin: 20px;
        }
        .continue {
            display: block;
            padding:10px 20px;
            text-align: center;
            border-radius:5px;
            margin: 35px;
            font-weight:bold;
            color: white;
            text-decoration: none;
            background-color:#007bff;

        }
        .continue:hover {
            background-color: #0056b3;
        }
       
.material-symbols-outlined {
    text-decoration:none;
    color:white;
  font-variation-settings:
  'FILL' 0,
  'wght' 400,
  'GRAD' 0,
  'opsz'< 24
} 
.cart-number{
    font-size:0.4em;
    position:absolute;
}
#user-profile {
    position: relative; /* So that the dropdown can be positioned absolutely within it */
}

.dropdown-menu {
    display: none; /* Hide the dropdown by default */
    position: absolute;
    width:130px;
    left: 50%; /* Center the dropdown horizontally relative to the profile icon */
    transform: translateX(-50%); /* Offset the dropdown to align it centrally */
    background-color: white;
    border: 1px solid #ddd;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    z-index: 1000; /* Ensure it appears above other content */
    min-width: 100px;
}

/* Style each link in the dropdown */
.dropdown-menu a {
    display: block;
    padding: 10px;
    color: black;
    text-decoration: none;
}

/* Change color on hover */
.dropdown-menu a:hover {
    background-color: #f0f0f0;
}

/* Show the dropdown when hovering over the profile icon container */
#user-profile:hover .dropdown-menu {
    display: block;
}
        .stock-info {
            font-size: 0.9em;
            color: #555;
            margin-left: 10px;
        }

        .alert {
            background-color: #f44336; /* Red */
            color: white;
            padding: 15px;
            margin: 20px;
            text-align: center;
            border-radius: 5px;
        }
        .out-of-stock {
            color: #f44336;
            font-weight: bold;
            margin-top: 5px;
        }
        .checkout.disabled {
        background-color: #ccc;
        color: #666;
        cursor: not-allowed;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
    }

    .checkout {
        background-color: #28a745;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        margin-left: 10px;
    }

    .checkout:hover {
        background-color: #218838;
    }

    .checkout.disabled:hover {
        background-color: #ccc;
    }

    .error-message {
        font-size: 0.9em;
    }
    </style>
</head>

<body>
  
    <header>
        <div class="container">
            <h1>PetsWorld</h1>
            <div class="header-content">
            <nav>
                <ul>
                    <li><a href="home-page.php">Home</a></li>
                    <li><a href="about.php">About</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            <div class="icons">
                <form class="search-container" action="search_product.php" method="get">
                    <input type="search" placeholder="Search products..." name="search_data">
                    <input type="submit" value="search" name="search_data_product">
                </form>
                <div class="icon" id="cart">
                <a class="material-symbols-outlined" href="cart.php">
            
shopping_cart<sup class="cart-number"><?php cart_item(); ?></sup>
</a>
                </div>
                <div class="icon" id="user-profile">
                <a class="material-symbols-outlined">
account_circle
</a>
    <div class="dropdown-menu" id="user-menu">
        <a href="./users_area/profilepage.php">My Account</a>
        <?php
        if(!isset($_SESSION['user_email'])){
            echo "<a href='./users_area/user_login.php'>Login</a>";
        }
        else{
            echo "<a href='./users_area/logout.php'>Logout</a>";
        }
        ?>
         <a href="./users_area/user_registration.php">Signup</a>
    </div>
</div>

                </div>
            </div>
        </div>
            </div>
    </header>

    <!-- Display session messages -->
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='alert'>".$_SESSION['message']."</div>";
        unset($_SESSION['message']);
    }
    ?>

    <section>
        <div class="cart-container">
            <h1>Your Cart</h1>
            <form action="" method="post">
            <?php
            global $con;
            if($user_id!==null){
                $total = 0;
                $has_out_of_stock_items = false; // Initialize the flag

                $cart_query = "SELECT * FROM `cart_details` WHERE user_id='$user_id'";
                $result = mysqli_query($con, $cart_query);

                if (mysqli_num_rows($result) == 0) {
                    echo '<div class="empty-cart-message"><h2>Your cart is empty!</h2><a href="home-page.php" class="continue">Continue Shopping</a></div>';
                } else {
                    // Process each cart item
                    while ($row = mysqli_fetch_assoc($result)) {
                        $item_id = $row['item_id'];
                        $item_type = $row['item_type'];
                        $quantity = $row['quantity'];
                        
                        if ($item_type === 'product') {
                            $select_query = "SELECT * FROM `products` WHERE product_id='$item_id'";
                            $item_result = mysqli_query($con, $select_query);
                            if ($item_row = mysqli_fetch_assoc($item_result)) {
                                $item_price = $item_row['product_price'];
                                $item_title = $item_row['product_title'];
                                $item_image = $item_row['product_image'];
                                $available_stock = $item_row['stock']; // Fetch available stock
                                $total += $item_price * $quantity;

                                if ($available_stock == 0) {
                                    $has_out_of_stock_items = true; // Set flag
                                }
                    
                                ?>
                                <div class="cart-item">
                                    <img src="./images/<?php echo $item_image ?>" alt="Product Image" class="product-image">
                                    <div class="product-details">
                                        <h3 class="product-title"><?php echo $item_title ?></h3>
                                        <div class="quantity-price">
                                            <label for="quantity_<?php echo $item_id ?>_product">Quantity:</label>
                                            <input type="number" name="quantity_<?php echo htmlspecialchars($item_id); ?>_product" id="quantity_<?php echo htmlspecialchars($item_id); ?>_product" value="<?php echo htmlspecialchars($quantity); ?>" 
                                            min="1" max="<?php echo htmlspecialchars($available_stock); ?>" <?php echo ($available_stock == 0) ? 'disabled' : ''; ?>>
                                            <span class="price">₹<?php echo $item_price * $quantity; ?></span>
                                            <span class="stock-info">(Available: <?php echo $available_stock; ?>)</span>
                                        </div>
                                        <?php
                    // Display out-of-stock message if applicable
                    if ($available_stock == 0) {
                        echo "<p class='out-of-stock'>This item is currently out of stock.</p>";
                    }
                    ?>

                                    </div>
                                    <button type="submit" class="update-button" name="update_<?php echo $item_id ?>_product">Update</button>
                                    <button type="submit" class="remove-button" name="remove_<?php echo $item_id ?>_product">Remove</button>

                                </div>
                                <?php
                            }
                        } else if ($item_type === 'pet') {
                            $select_query = "SELECT * FROM `pets` WHERE pet_id='$item_id'";
                            $item_result = mysqli_query($con, $select_query);
                            if ($item_row = mysqli_fetch_assoc($item_result)) {
                                $item_price = $item_row['pet_price'];
                                $item_title = $item_row['pet_title'];
                                $item_image = $item_row['pet_image'];
                                $available_stock = $item_row['stock']; // Fetch available stock
                                $total += $item_price * $quantity;
                                if ($available_stock == 0) {
                                    $has_out_of_stock_items = true; // Set flag
                                }
                    
                                ?>
                                <div class="cart-item">
                                    <img src="./images/<?php echo $item_image ?>" alt="Pet Image" class="product-image">
                                    <div class="product-details">
                                        <h3 class="product-title"><?php echo $item_title ?></h3>
                                        <div class="quantity-price">
                                            <label for="quantity_<?php echo $item_id ?>_pet">Quantity:</label>
                                            <input type="number" name="quantity_<?php echo $item_id ?>_pet" 
                                           id="quantity_<?php echo $item_id ?>_pet"  value="<?php echo $quantity ?>"  min="1"  max="<?php echo $available_stock; ?>"  <?php echo $available_stock == 0 ? 'disabled' : ''; ?>>
                                            <span class='price'>₹<?php echo $item_price * $quantity; ?></span>
                                            <span class="stock-info">(Available: <?php echo $available_stock; ?>)</span>
                                        </div>
                                        <?php
                    // Display out-of-stock message if applicable
                    if ($available_stock == 0) {
                        echo "<p class='out-of-stock'>This item is currently out of stock.</p>";
                    }
                    ?>

                                    </div>
                                    <button type="submit" class="update-button" name="update_<?php echo $item_id ?>_pet">Update</button>
                                    <button type="submit" class="remove-button" name="remove_<?php echo $item_id ?>_pet">Remove</button>

                                </div>
                                <?php
            
                            }
                        }
                    }
                ?>
                   <div class="actions">
                   <a href="home-page.php" class="continue-shopping">Continue Shopping</a>
                   <?php if (!$has_out_of_stock_items): ?>
                   <a href="./users_area/checkout.php?user_id=<?php echo $user_id; ?>" class="checkout">Checkout</a>
                   <?php else: ?>
                   <button class="checkout disabled" disabled>Checkout (Unavailable)</button>
                   <p class="error-message" style="color: red; margin-top: 10px;"> Some items in your cart are out of stock. Please remove them to proceed.</p>
    <?php endif; ?>
</div>

                    <?php
                }
            } else {
                echo '<p>Please log in to view your cart.</p>';
            }
            ?>
            </form>
        </div>
    </section>
</body>
</html>
