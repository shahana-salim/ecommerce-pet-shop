<?php
include('../includes/connect.php');
if(isset($_POST['insert_product'])){
    $product_title = mysqli_real_escape_string($con, $_POST['product-title']);
    $product_description = mysqli_real_escape_string($con, $_POST['product-description']);
    $product_category = mysqli_real_escape_string($con, $_POST['product-category']);
    $product_price=$_POST['product-price'];
    $product_keyword = mysqli_real_escape_string($con, $_POST['product-keyword']);
    $product_stock=$_POST['product-stock'];
    $product_status='available';
    // accessing images
    $product_image=$_FILES['product-image']['name'];
    // accessing image tmp name
    $product_temp_image=$_FILES['product-image']['tmp_name'];
   
    if($product_title=='' or $product_description=='' or $product_keyword=='' or $product_category=='' or $product_price=='' or $product_image=='' or $product_stock==''){
    echo "<script>alert('please fill all the fields')</script>";
    exit();
     }

     $select_query="Select * from `products` where product_title= '$product_title'";
     $result_select=mysqli_query($con,$select_query);
     $number=mysqli_num_rows($result_select);
     if($number>0){
         echo "<script>alert('This category is already present')</script>";
     }
     else{
        move_uploaded_file($product_temp_image,"./product-images/$product_image");

        $insert_products="insert into `products` (product_title,product_description,product_keyword,product_category_id,product_image,product_price,product_date,product_status,stock) values
         ('$product_title','$product_description','$product_keyword','$product_category','$product_image','$product_price',NOW(),'$product_status',$product_stock)";
        $result_query=mysqli_query($con,$insert_products);
        if($result_query){
            echo "<script>alert('successfully inserted the product')</script>";
        }
     }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Add Product</title>
    <link rel="stylesheet" href="insert-product.css">
</head>
<body>
    <div class="container">
    <header class="sidebar-header">
        <a href="admin-panel.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
                </a>
            <h1>Add New Product</h1>
        </header>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="product-title">Product Title:</label>
                <input type="text" id="product-title" name="product-title" required>
            </div>

            <div class="form-group">
                <label for="product-description">Product Description:</label>
                <textarea id="product-description" name="product-description" rows=4></textarea>
            </div>
            <div class="form-group">
                <label for="product-keyword">Product Keyword:</label>
                <input type="text" id="product-keyword" name="product-keyword" required>
            </div>

            <div class="form-group">
                <label for="product-category">Select Category:</label>
                <select id="product-category" name="product-category" required>
                    <option value="" disabled selected>Select a category</option>
                    <?php
                    $select_query="select * from `product_categories` where product_category_status='available'";
                    $result_query=mysqli_query($con,$select_query);
                    while($row=mysqli_fetch_assoc($result_query)){
                    $product_category_title=$row['product_category_title'];
                    $product_category_id=$row['product_category_id'];
                    echo  "<option value='$product_category_id'> $product_category_title</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="product-image">Upload Image:</label>
                <input type="file" id="product-image" name="product-image" accept="image/*" required>
            </div>

            <div class="form-group">
                <label for="product-price">Price:</label>
                <input type="number" id="product-price" name="product-price" min="1" required>
            </div>
            <div class="form-group">
                <label for="product-stock">Stock:</label>
                <input type="number" id="product-stock" name="product-stock" min="0" required>
            </div>

            <button type="submit" name="insert_product" class="submit-button">Insert</button>
        </form>
    </div>
</body>
</html>
