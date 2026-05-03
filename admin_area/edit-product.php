
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Edit Product</title>
    <link rel="stylesheet" href="insert-product.css">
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
        <a href="view-product.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
                </a>
            <h1>Edit Product</h1>
        </header>
        <?php 
        include('../includes/connect.php');
        if(isset($_GET['product_id']))
        $edit_id=($_GET['product_id']);
        $get_data="select * from `products` where product_id=$edit_id";
        $result=mysqli_query($con,$get_data);
        $row=mysqli_fetch_assoc($result);
        $product_title=$row['product_title'];
        $product_description=$row['product_description'];
        // $product_description = htmlspecialchars($row['product_description']); this will also work
        $product_keyword=$row['product_keyword'];
        $product_category_id=$row['product_category_id'];
        $product_image=$row['product_image'];
        $product_price=$row['product_price'];
        $product_stock=$row['stock'];

        // fetching category name
        $select_query="select * from `product_categories` where product_category_id=$product_category_id";
        $result_query=mysqli_query($con,$select_query);
        $row=mysqli_fetch_assoc($result_query);
        $product_category_title=$row['product_category_title'];
        ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="product-title">Product Title:</label>
                <input type="text" id="product-title" name="product-title"  value="<?php echo $product_title ?>"required>
            </div>

            <div class="form-group">
                <label for="product-description">Product Description:</label>
                <textarea id="product-description" name="product-description" rows="4"><?php echo $product_description; ?></textarea>
            </div>
            <div class="form-group">
                <label for="product-keyword">Product Keyword:</label>
                <input type="text" id="product-keyword" name="product-keyword"  value="<?php echo $product_keyword ?>"required>
            </div>

            <div class="form-group">
                <label for="product-category">Select Category:</label>
                <select id="product-category" name="product-category" required>
                    <option value="<?php echo $product_category_id ?>"><?php echo $product_category_title ?></option>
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
                <label for="product-image"  >Upload Image:</label>
                <input type="file" id="product-image" name="product-image"  accept="image/*">
                <div>
                <p style="font-size: 14px;">Current Image:</p>
                <img src="../images/<?php echo $product_image ?>" class="image" >
                </div>
                <input type="hidden" name="current_image" value="<?php echo $product_image; ?>">
            </div>

            <div class="form-group">
                <label for="product-price">Price:</label>
                <input type="number" id="product-price" name="product-price"  value="<?php echo $product_price ?>" required>
            </div>
            <div class="form-group">
                <label for="product-stock">Stock:</label>
                <input type="number" id="product-stock" name="product-stock" min="0" value="<?php echo $product_stock ?>" required>
            </div>

            <button type="submit" name="edit_product" class="submit-button">Update</button>
        </form>
    </div>
</body>
</html>
<?php
if(isset($_POST['edit_product'])){
    $product_title = mysqli_real_escape_string($con, $_POST['product-title']);
    $product_description = mysqli_real_escape_string($con, $_POST['product-description']);
    $product_category = mysqli_real_escape_string($con, $_POST['product-category']);
     $product_price=$_POST['product-price'];
     $product_stock=$_POST['product-stock'];
     $product_keyword = mysqli_real_escape_string($con, $_POST['product-keyword']);
     $product_status='available';

      // Check if a new image is uploaded
    if (!empty($_POST['product-image'])) {
        $product_image=$_POST['product-image'];
    } else {
        // If no new image is uploaded, retain the current image
        $product_image = $_POST['current_image'];
    }

      if($product_title=='' or $product_keyword=='' or $product_category=='' or $product_price=='' or $product_description=='' or $product_stock==''){
        echo "<script>alert('please fill all the fields')</script>";
        exit();
        }
        else{
        
            $update_products="update  `products` set product_title='$product_title',product_description='$product_description',
            product_keyword='$product_keyword',product_category_id='$product_category',product_image='$product_image',
            product_price='$product_price',product_date=NOW(),product_status='$product_status',stock='$product_stock' where product_id=$edit_id";
            $result_update=mysqli_query($con,$update_products);
            if($result_query){
                 echo "<script>alert('successfully updated the product')</script>";
                 echo "<script>window.open('view-product.php','_self')</script>";
                }
             }
        }

?>