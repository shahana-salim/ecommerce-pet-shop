<?php
include('../includes/connect.php');
if(isset($_POST['insert_pet'])){
    $pet_title = mysqli_real_escape_string($con, $_POST['pet-title']);
    $pet_description = mysqli_real_escape_string($con, $_POST['pet-description']);
    $pet_category = mysqli_real_escape_string($con, $_POST['pet-category']);
    $pet_price=$_POST['pet-price'];
    $pet_keyword = mysqli_real_escape_string($con, $_POST['pet-keyword']);
    $pet_stock=$_POST['pet-stock'];
    $pet_status='available';
    // accessing images
    $pet_image=$_FILES['pet-image']['name'];
    // accessing image tmp name
    $pet_temp_image=$_FILES['pet-image']['tmp_name'];

    if($pet_title=='' or $pet_description=='' or $pet_keyword=='' or $pet_category=='' or $pet_price=='' or $pet_image=='' or $pet_stock==''){
    echo "<script>alert('please fill all the fields')</script>";
    exit();
     }
      
     $select_query="Select * from `pets` WHERE pet_title= '$pet_title'";
     $result_select=mysqli_query($con,$select_query);
     $number=mysqli_num_rows($result_select);
     if($number>0){
         echo "<script>alert('This category is already present')</script>";
     }
     else{
        move_uploaded_file($pet_temp_image,"./product-images/$pet_image");

        $insert_pets="insert into `pets` (pet_title,pet_description,pet_keyword,pet_category_id,pet_image,pet_price,pet_date,pet_status,stock) values
         ('$pet_title','$pet_description','$pet_keyword','$pet_category','$pet_image','$pet_price',NOW(),'$pet_status',$pet_stock)";
        $result_query=mysqli_query($con,$insert_pets);
        if($result_query){
            echo "<script>alert('successfully inserted the pet')</script>";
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
            <h1>Add New Pet</h1>
        </header>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="pet-title">Pet Title:</label>
                <input type="text" id="pet-title" name="pet-title" required>
            </div>

            <div class="form-group">
                <label for="pet-description">Pet Description:</label>
                <textarea id="pet-description" name="pet-description" rows=4 required></textarea>
            </div>
            <div class="form-group">
                <label for="pet-keyword">Pet Keyword:</label>
                <input type="text" id="pet-keyword" name="pet-keyword" required>
            </div>

            <div class="form-group">
                <label for="pet-category">Select Category:</label>
                <select id="pet-category" name="pet-category" required>
                    <option value="" disabled selected>Select a category</option>
                    <?php
                    $select_query="select * from `pet_categories` where pet_category_status='available'";
                    $result_query=mysqli_query($con,$select_query);
                    while($row=mysqli_fetch_assoc($result_query)){
                    $pet_category_title=$row['pet_category_title'];
                    $pet_category_id=$row['pet_category_id'];
                    echo  "<option value='$pet_category_id'> $pet_category_title</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="pet-image">Upload Image:</label>
                <input type="file" id="pet-image" name="pet-image" accept="image/*" required>
            </div>

            <div class="form-group">
                <label for="pet-price">Price:</label>
                <input type="number" id="pet-price" name="pet-price" min="1" required>
            </div>
            <div class="form-group">
                <label for="pet-stock">Stock:</label>
                <input type="number" id="pet-stock" name="pet-stock" min="0" required>
            </div>

            <button type="submit" name="insert_pet" class="submit-button">Insert</button>
        </form>
    </div>
</body>
</html>
