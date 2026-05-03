<?php
//function for getting pets when click on categories
function get_pet_categories_old(){
    global $con;
    if(isset($_GET['pet_category'])){
        $pet_category_id=$_GET['pet_category'];
        $select_query="select * from `pets` where pet_category_id= $pet_category_id  AND pet_status = 'available'";
        $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows==0){
            echo "<h2> No stocks for this category</h2>";
        }
        while($row=mysqli_fetch_assoc($result_query)){
            $pet_id=$row['pet_id'];
            $pet_title=$row['pet_title'];
            $pet_description=$row['pet_description'];
            $pet_image=$row['pet_image'];
            $pet_price=$row['pet_price'];
            $pet_category_id=$row['pet_category_id'];
        
        echo "<div class='dog-card'>
            <img src='./admin_area/product-images/$pet_image' alt='$pet_title'>
            <div class='dog-info'>
                <h3>$pet_title</h3>
                <div class='price'>₹$pet_price</div>
                <a href='viewpet.php?pet_id=$pet_id' class='view'>View</a>
            </div>
        </div>";
    }
}

}

function get_pet_categories() {
    global $con;
    if (isset($_GET['pet_category'])) {
        $pet_category_id = $_GET['pet_category'];
        $select_query = "SELECT * FROM `pets` WHERE pet_category_id = $pet_category_id AND pet_status = 'available'";
        $result_query = mysqli_query($con, $select_query);
        $num_of_rows = mysqli_num_rows($result_query);
        if ($num_of_rows == 0) {
            echo "<h2>No stocks for this category</h2>";
        }
        while ($row = mysqli_fetch_assoc($result_query)) {
            $pet_id = $row['pet_id'];
            $pet_title = $row['pet_title'];
            $pet_description = $row['pet_description'];
            $pet_image = $row['pet_image'];
            $pet_price = $row['pet_price'];
            $pet_category_id = $row['pet_category_id'];
            $pet_stock = $row['stock']; 

            // Determine if the pet is out of stock
            $out_of_stock = $pet_stock <= 0;

            echo "<div class='dog-card'>
                <div class='image-container'>
                    <img src='./admin_area/product-images/$pet_image' alt='$pet_title'>
                    " . ($out_of_stock ? "<div class='out-of-stock-overlay'>Out of Stock</div>" : "") . "
                </div>
                <div class='dog-info'>
                    <h3>$pet_title</h3>
                    <div class='price'>₹$pet_price</div>
                    <a href='viewpet.php?pet_id=$pet_id' class='view'>View</a>
                </div>
            </div>";
        }
    }
}



// function for getting products when click on products

function get_product_categories(){
    global $con;
    if(isset($_GET['product_category'])){
        $product_category_id=$_GET['product_category'];
        $select_query="select * from `products` where product_category_id= $product_category_id AND product_status = 'available'";
        $result_query=mysqli_query($con,$select_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows==0){
            echo "<h2> No stocks for this category</h2>";
        }
        while($row=mysqli_fetch_assoc($result_query)){
            $product_id=$row['product_id'];
            $product_title=$row['product_title'];
            $product_description=$row['product_description'];
            $product_image=$row['product_image'];
            $product_price=$row['product_price'];
            $product_category_id=$row['product_category_id'];
            $product_stock = $row['stock']; 

            // Determine if the pet is out of stock
            $out_of_stock = $product_stock <= 0;

        
        echo "<div class='dog-card'>
          <div class='image-container'>
                    <img src='./admin_area/product-images/$product_image' alt='$product_title'>
                    " . ($out_of_stock ? "<div class='out-of-stock-overlay'>Out of Stock</div>" : "") . "
                </div>
            <div class='dog-info'>
                <h3>$product_title</h3>
                <div class='price'>₹$product_price</div>
                <a href='viewproduct.php?product_id=$product_id' class='view'>View</a>
            </div>
        </div>";
    }
}

}
// searching pets
function search_pet(){
    global $con;
    if(isset($_GET['search_data_product'])){
        $search_data_value=$_GET['search_data'];
        $search_query="select * from `pets` where pet_keyword like '%$search_data_value%' AND pet_status = 'available'";
        $result_query=mysqli_query($con,$search_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows == 0){
            $results_found = false;
        } else {
            $results_found = true;
        while($row=mysqli_fetch_assoc($result_query)){
            $pet_id=$row['pet_id'];
            $pet_title=$row['pet_title'];
            $pet_description=$row['pet_description'];
            $pet_image=$row['pet_image'];
            $pet_price=$row['pet_price'];
            $pet_category_id=$row['pet_category_id'];
        
        echo "<div class='dog-card'>
            <img src='./admin_area/product-images/$pet_image' alt='$pet_title'>
            <div class='dog-info'>
                <h3>$pet_title</h3>
                <div class='price'>₹$pet_price</div>
                <a href='viewpet.php?pet_id=$pet_id' class='view'>View</a>
            </div>
        </div>";
    }
}
    }
    return $results_found;
}
// searching products
function search_product(){
    global $con;
    if(isset($_GET['search_data_product'])){
        $search_data_value=$_GET['search_data'];
        $search_query="select * from `products` where product_keyword like '%$search_data_value%' AND product_status = 'available'";
        $result_query=mysqli_query($con,$search_query);
        $num_of_rows=mysqli_num_rows($result_query);
        if($num_of_rows == 0){
            $results_found = false;
        } else {
            $results_found = true;
        while($row=mysqli_fetch_assoc($result_query)){
            $product_id=$row['product_id'];
            $product_title=$row['product_title'];
            $product_description=$row['product_description'];
            $product_image=$row['product_image'];
            $product_price=$row['product_price'];
            $product_category_id=$row['product_category_id'];
        
        echo "<div class='dog-card'>
            <img src='./admin_area/product-images/$product_image' alt='$product_title'>
            <div class='dog-info'>
                <h3>$product_title</h3>
                <div class='price'>₹$product_price</div>
                 <a href='viewproduct.php?product_id=$product_id' class='view'>View</a>
            </div>
        </div>";
    }
}
    }
   return $results_found;
}
 // view pet
 function view_pet_old(){
    global $con;
    if(isset($_GET['pet_id'])){
        $pet_id=$_GET['pet_id'];
        $select_query="select * from `pets` where pet_id= $pet_id";
        $result_query=mysqli_query($con,$select_query);
        while($row=mysqli_fetch_assoc($result_query)){
            $pet_id=$row['pet_id'];
            $pet_title=$row['pet_title'];
            $pet_descriptionn=$row['pet_description'];
            $pet_image=$row['pet_image'];
            $pet_price=$row['pet_price'];
            $pet_description=nl2br(htmlspecialchars($pet_descriptionn));

         echo 
         "<section class='product-view'>
         <div class='product-image'>
            <img src='./admin_area/product-images/$pet_image' alt='Pet Name'>
            </div>
        <div class='product-details'>
            <h1>$pet_title</h1>
            <p class='price'>₹$pet_price</p>
            
            <a href='cart.php?add_to_cart=$pet_id&type=pet' class='add-to-cart'>Add to Cart</a>
             <a href='buy-now.php?buy_now=$pet_id&type=pet' class='add-to-cart'>Buy Now</a>
            <p class='description'>
                <strong>Details</strong><br><br>
               $pet_description</p>
        </div>
        </section>";
    }
}
 }


 function view_pet() {
    global $con;
    if (isset($_GET['pet_id'])) {
        $pet_id = $_GET['pet_id'];
        $select_query = "SELECT * FROM `pets` WHERE pet_id = $pet_id";
        $result_query = mysqli_query($con, $select_query);
        
        while ($row = mysqli_fetch_assoc($result_query)) {
            $pet_id = $row['pet_id'];
            $pet_title = $row['pet_title'];
            $pet_descriptionn = $row['pet_description'];
            $pet_image = $row['pet_image'];
            $pet_price = $row['pet_price'];
            $pet_stock = $row['stock']; 
            $pet_description = nl2br(htmlspecialchars($pet_descriptionn));

            echo "<section class='product-view'>
                <div class='product-image'>
                    <img src='./admin_area/product-images/$pet_image' alt='Pet Name'>
                </div>
                <div class='product-details'>
                    <h1>$pet_title</h1>
                    <p class='price'>₹$pet_price</p>";

            // Check stock availability
            if ($pet_stock > 0) {
                echo "<a href='cart.php?item_id=$pet_id&type=pet' class='add-to-cart'>Add to Cart</a>
                      <a href='buy-now.php?item_id=$pet_id&type=pet' class='add-to-cart'>Buy Now</a>";
            } else {
                echo "<p class='out-of-stock'>Out of Stock</p>";
            }

            echo "<p class='description'>
                    <strong>Details</strong><br><br>
                    $pet_description
                </p>
                </div>
            </section>";
        }
    }
}


  // view products
  function view_product(){
     global $con;
     if(isset($_GET['product_id'])){
         $product_id=$_GET['product_id'];
         $select_query="select * from `products` where product_id= $product_id";
         $result_query=mysqli_query($con,$select_query);
         while($row=mysqli_fetch_assoc($result_query)){
             $product_id=$row['product_id'];
             $product_title=$row['product_title'];
             $product_descriptionn=$row['product_description'];
             $product_image=$row['product_image'];
             $product_price=$row['product_price'];
             $product_stock = $row['stock']; 
             $product_description=nl2br(htmlspecialchars($product_descriptionn));

           
          echo 
          "<section class='product-view'>
          <div class='product-image'>
             <img src='./admin_area/product-images/$product_image' alt='produc Name'>
             </div>
         <div class='product-details'>
             <h1>$product_title</h1>
             <p class='price'>₹$product_price</p>";
             if ($product_stock > 0) {
             
            echo  "<a href='cart.php?item_id=$product_id&type=product' class='add-to-cart'>Add to cart</a>
              <a href='buy-now.php?item_id=$product_id&type=product' class='add-to-cart'>Buy Now</a>";
             }
             else{
                echo "<p class='out-of-stock'>Out of Stock</p>";
             }
            echo "<p class='description'>
                 <strong>Details</strong><br><br>
                $product_description</p>
         </div>
         </section>";
     }
 }
  }
 


//cart function
function cart() {
    // session_start(); // Ensure session is started
    if (isset($_GET['item_id']) && isset($_GET['type'])) {
        global $con;
        $item_id = $_GET['item_id'];
        $item_type = $_GET['type'];  // 'pet' or 'product'

        // Check if the user is logged in
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];

            // Check if the item is already in the cart
            $select_query = "SELECT * FROM `cart_details` WHERE user_id = $user_id AND item_id = '$item_id' AND item_type = '$item_type'";
            $result_query = mysqli_query($con, $select_query);

            if (mysqli_num_rows($result_query) > 0) {
                echo "<script>alert('This item is already present inside cart');</script>";
            } else {
                // Attempt to insert the new item
                $insert_query = "INSERT INTO `cart_details` (user_id, item_id, item_type) VALUES ($user_id, '$item_id', '$item_type')";
                if (mysqli_query($con, $insert_query)) {
                    echo "<script>alert('Item is added to cart');</script>";
                } else {
                    // Detailed error output for debugging
                    echo "<script>alert('Error adding item to cart: " . mysqli_error($con) . "');</script>";
                }
            }
            echo "<script>window.open('home-page.php','_self');</script>";
        } else {
            // Redirect to login if not logged in
            echo "<script>alert('You need to be logged in to add items to the cart.')</script>";
             echo "<script>window.open('./users_area/user_login.php','_self')</script>";
            exit();
        }
    }
}


// function to get cart item number
function cart_item(){
    // session_start();
        global $con;
        $count_cart_items = 0;  
          
        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
        $select_query = "SELECT * FROM `cart_details` WHERE user_id=$user_id";
        $result_query=mysqli_query($con,$select_query);
        $count_cart_items=mysqli_num_rows($result_query);
        }
    echo $count_cart_items;

}

?>
