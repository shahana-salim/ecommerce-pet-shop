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
    <title>pets</title>
    <link rel="stylesheet" href="pets.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
    <style>
.material-symbols-outlined {
    text-decoration:none;
    color:white;
  font-variation-settings:
  'FILL' 0,
  'wght' 400,
  'GRAD' 0,
  'opsz' 24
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

/* display out of stock message */
.image-container {
    position: relative;
}

/* Styles for the out-of-stock overlay */
.out-of-stock-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(255, 255, 255, 0.8); /* Slightly transparent background */
    color: #ff0000; /* Red text color */
    font-weight: bold;
    padding: 5px 10px;
    border-radius: 5px;
    text-align: center;
    z-index: 1;
}

/* Makes the image semi-transparent when out of stock */
.out-of-stock-overlay + img {
    opacity: 0.5;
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

    <section class="dog-category">
        <h2>Our Breeds</h2>
        <?php
        get_pet_categories();
        ?>
   
    </section>
</body>
</html>
