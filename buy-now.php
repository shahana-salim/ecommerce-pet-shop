<?php
session_start();
include('includes/connect.php'); 
include('functions/common-function.php');

// Check if user is logged in
if (!isset($_SESSION['user_email'])) {
    // header("Location: ./users_area/user_login.php");
    echo "<script>alert('You need to be logged in to buy item.');
     window.location.href='./users_area/user_login.php';</script>";
    exit();
}

if (isset($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$email'";
    $result = mysqli_query($con, $select_query);
    $user_data = mysqli_fetch_assoc($result);

    // Check if the user is blocked
    if ($user_data['status'] === 'blocked') {
        // Log out the user
        session_unset();
        session_destroy();
        echo "<script>alert('Your account has been blocked. Please contact support.'); window.location.href='./users_area/user_login.php';</script>";
        exit();
    }
}

// Fetch user ID from session
$user_email = $_SESSION['user_email'];
$query = "SELECT user_id FROM user_table WHERE user_email = '$user_email'";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
$user_id = $row['user_id'];

// Fetch item details based on URL parameters
$item_id = $_GET['item_id'] ?? null;
$item_type = $_GET['type'] ?? null;

// Debugging output
if (!$item_id || !$item_type) {
    echo "<h2>Invalid request! Item ID or type is missing.</h2>";
    exit();
}

$item_details = null;

// Fetch item details based on type
if ($item_type === 'product') {
    $query = "SELECT * FROM products WHERE product_id='$item_id'";
} else if ($item_type === 'pet') {
    $query = "SELECT * FROM pets WHERE pet_id='$item_id'";
} else {
    echo "<h2>Invalid item type!</h2>";
    exit();
}

$result = mysqli_query($con, $query);
if ($result && mysqli_num_rows($result) > 0) {
    $item_details = mysqli_fetch_assoc($result);
} else {
    echo "<h2>Item not found!</h2>";
    exit();
}

$available_stock = $item_details['stock'] ?? 0; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Now</title>
    <link rel="stylesheet" href="home-page.css">
    <link rel="stylesheet" href="cart.css"> 
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
        .material-symbols-outlined {
            text-decoration:none;
            color:white;
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' < 24;
        } 
        .cart-number{
            font-size:0.4em;
            position:absolute;
        }
        /* Ensure the profile icon container is positioned relative */
        #user-profile {
            position: relative; /* So that the dropdown can be positioned absolutely within it */
        }
        /* Style the dropdown menu */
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
        .checkout {
            background-color: #28a745;
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .checkout:hover {
            background-color: #218838;
        }
    </style>
    <script>
        function updatePrice() {
            const quantity = document.getElementById('quantity').value;
            const itemPrice = parseFloat(document.getElementById('item-price').textContent);
            const subtotal = quantity * itemPrice;

            document.getElementById('subtotal-price').textContent = subtotal.toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            const checkoutLink = document.getElementById('checkout-link');

            // Function to update the checkout link based on quantity
            function updateCheckoutLink() {
                const quantity = quantityInput.value;
                const checkoutUrl = `./users_area/checkout2.php?user_id=<?php echo htmlspecialchars($user_id); ?>&item_id=<?php echo htmlspecialchars($item_id); ?>&item_type=<?php echo htmlspecialchars($item_type); ?>&quantity=${quantity}`;
                checkoutLink.href = checkoutUrl;
                console.log("Checkout URL:", checkoutUrl); // Log the URL to the console
            }

            // Initial setup
            updateCheckoutLink();
            updatePrice(); // Set initial subtotal on page load

            // Add event listener for quantity input changes
            quantityInput.addEventListener('input', function() {
                const quantity = parseInt(quantityInput.value, 10);
                if (quantity > <?php echo $available_stock; ?>) {
                    alert("You are trying to exceed the available quantity.");
                    quantityInput.value = <?php echo $available_stock; ?>; // Reset to available stock
                }
                updatePrice();
                updateCheckoutLink(); // Update link on quantity change
            });

            // Adding click event to handle checkout link
            checkoutLink.addEventListener('click', function(e) {
                if (quantityInput.value <= 0) {
                    e.preventDefault(); // Prevent navigation
                    alert("Please select a quantity greater than 0.");
                }
            });
        });
    </script>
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
    </header>
    <section>
        <div class="cart-container">
            <h1>Buy Now</h1>
            <div class="cart-item">
                <img src="./images/<?php echo $item_details['product_image'] ?? $item_details['pet_image']; ?>" alt="Product Image" class="product-image">
                <div class="product-details">
                    <h3 class="product-title"><?php echo $item_details['product_title'] ?? $item_details['pet_title']; ?></h3>
                    <form id="buy-now-form" onsubmit="return false;">
                        <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                        <input type="hidden" name="item_type" value="<?php echo $item_type; ?>">
                        <div class="quantity-price">
                            <label for="quantity">Quantity:</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" required>
                            <span class="stock-info">(Available: <?php echo $available_stock; ?>)</span>
                        </div>
                    </form><br>
                    <span class="price">Price: ₹<span id="item-price"><?php echo $item_details['product_price'] ?? $item_details['pet_price']; ?></span></span>
                </div>
            </div>
            <div class="subtotal">
                <span>Subtotal:</span>
                <span class="subtotal-amount" id="subtotal-amount">₹<span id="subtotal-price"><?php echo $item_details['product_price'] ?? $item_details['pet_price']; ?></span></span>
            </div>
            <div class="actions">
                <a id="checkout-link" class="checkout" href="#">Checkout</a>
            </div>
        </div>
    </section>
</body>
</html>
