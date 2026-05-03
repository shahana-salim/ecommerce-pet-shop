<?php
include('../includes/connect.php');
if(isset($_POST['insert_product_cat'])){
    // $product_category_title=$_POST['product_cat_title'];
    $product_category_title= mysqli_real_escape_string($con, $_POST['product_cat_title']);
    $product_category_image=$_POST['product_cat_image'];
    $product_category_status='available';
    $select_query="Select * from `product_categories` where product_category_title= '$product_category_title'";
    $result_select=mysqli_query($con,$select_query);
    $number=mysqli_num_rows($result_select);
    if($number>0){
        echo "<script>alert('This category is already present')</script>";
    }
    else{
    $insert_query="insert into `product_categories` (product_category_title,product_category_image,product_category_status) values ('$product_category_title','$product_category_image','$product_category_status')";
    $result=mysqli_query($con,$insert_query);
    if($result){
        echo "<script>alert('category has been inserted successfully')</script>";
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert product Category</title>
    <link rel="stylesheet" href="edit-pet-category.css">
</head>
<body>
<div class="container">
    <header class="sidebar-header">
        <a href="admin-panel.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
                </a>
            <h1>Insert product category</h1>
        </header>
    <div class="insert-category-container">
        <form action="" method="post">
            <label for="product_cat_title">Category Name:</label>
            <input type="text" name="product_cat_title" id="product_cat_title" placeholder="Enter category name" required>
            
            <label for="product_cat_image">Category Image:</label>
            <input type="file" name="product_cat_image" id="product_cat_image" accept="image/*" required>

            <button type="submit" name="insert_product_cat">Insert</button>
        </form>
    </div>
</div>
</body>
</html>
