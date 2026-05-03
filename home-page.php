<!--include file-->
<?php
include('includes/connect.php');
session_start();
include('functions/common-function.php');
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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home page</title>
    <link rel="stylesheet" href="home-page.css"> 
    <link rel="stylesheet" href="categories.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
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


.dropdown-menu a:hover {
    background-color: #f0f0f0;
}
#user-profile:hover .dropdown-menu {
    display: block;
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
                    <!-- <li><a href="#home">Home</a></li> -->
                    <li><a href="#pets">Pets</a></li>
                    <li><a href="#products">Products</a></li>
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
            
shopping_cart<sup class="cart-number"><?php echo cart_item(); ?></sup>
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

    <main>
        <section id="home" class="hero">
            <div class="hero-content">
                <h2>Find Your Perfect Pet</h2>
                <p>Discover a wide range of pets and products to make your furry friends happy.</p>
                <a href="#pets" class="btn">Shop Now</a>
            </div>
        </section>
        <section id="pets" class="categories">
            <h2>Live Pets</h2>
            <div class="category-grid">
            <?php
            $select_pets="select * from `pet_categories` where pet_category_status='available'";
            $result_pets=mysqli_query($con,$select_pets);
            while($row_data=mysqli_fetch_assoc($result_pets)){
                $pet_category_title=$row_data['pet_category_title'];
                $pet_category_id=$row_data['pet_category_id'];
                $pet_category_image = '' . htmlspecialchars($row_data['pet_category_image']);
            echo "<div class='category'>
                    <img src='images/$pet_category_image' alt='pet_category_title'>
                    <h3><a class='types-of-pets' href='pets.php?pet_category=$pet_category_id'>$pet_category_title</a></h3>
                </div>";
            }
            ?>
            </div>
        </section>

        <section  id="products" class="categories">
            <h2>Product Categories</h2>
            <div class="category-grid">
            <?php
            $select_products="select * from `product_categories`  where product_category_status='available'";
            $result_products=mysqli_query($con,$select_products);
            while($row_data=mysqli_fetch_assoc($result_products)){
                $product_category_title=$row_data['product_category_title'];
                $product_category_id=$row_data['product_category_id'];
                $product_category_image = '' . htmlspecialchars($row_data['product_category_image']);
            echo "<div class='category'>
                    <img src='images/$product_category_image' alt='product_category_title'>
                    <h3><a class='types-of-pets' href='products.php?product_category=$product_category_id'>$product_category_title</a></h3>
                </div>";
            }
            ?>
            </div>
        </section>
    
    </main>
<br>
    <footer>
 <p>&copy; 2024 Pet Shop. All rights reserved.</p>
    </footer>
</body>
</html>