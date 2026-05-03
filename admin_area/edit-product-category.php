
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit product Category</title>
    <link rel="stylesheet" href="edit-pet-category.css">
    <style>
        .image{
            width:80px;
            height:80px;
        }
    </style>
</head>
<body>
<div class="container">
    <header class="sidebar-header">
        <a href="view-product-categories.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
                </a>
            <h1>Edit product category</h1>
        </header>
    <?php
    if(isset($_GET['edit_product_category'])){
        include('../includes/connect.php');
        $edit_product_category_id=$_GET['edit_product_category'];
        $get_product_category="select * from `product_categories` where product_category_id=$edit_product_category_id";
        $result=mysqli_query($con,$get_product_category);
        $row=mysqli_fetch_assoc($result);
        $product_category_title=$row['product_category_title'];
        $product_category_image=$row['product_category_image'];
        

    }
    ?>
    <div class="insert-category-container">
        <form action="" method="post">
            <label for="product_cat_title">Category Name:</label>
            <input type="text" name="product_cat_title" id="product_cat_title" value="<?php echo $product_category_title; ?>" required>

            <label for="product_cat_image">Category Image:</label>
            <input type="file" name="product_cat_image" id="product_cat_image" accept="image/*">
            <div>
            <p style="font-size: 14px;">Current Image:</p>
            <img src="../images/<?php echo $product_category_image; ?>" class="image" >
            </div>
            <input type="hidden" name="current_image" value="<?php echo $product_category_image; ?>">

            <button type="submit" name="edit_product_cat">Update</button>
        </form>
    </div>
</div>
</body>
</html>
<?php
if(isset($_POST['edit_product_cat'])){
    $product_category_title= mysqli_real_escape_string($con, $_POST['product_cat_title']);
    $product_category_image=$_POST['product_cat_image'];
      // Check if a new image is uploaded
      if (!empty($_POST['product_cat_image'])) {
        $product_category_image=$_POST['product_cat_image'];
    } else {
        // If no new image is uploaded, retain the current image
        $product_category_image = $_POST['current_image'];
    }
    if($product_category_title==''){
    echo "<script>alert('please fill all the fields')</script>";
    exit();
    }
    else{
           $update_product_category="update  `product_categories` set product_category_title='$product_category_title',product_category_image='$product_category_image' where product_category_id=$edit_product_category_id";
           $result_update=mysqli_query($con,$update_product_category);
           if($result_update){
                echo "<script>alert('successfully updated the category')</script>";
                echo "<script>window.open('view-product-categories.php','_self')</script>";
               }
            }
        }
       
 ?>