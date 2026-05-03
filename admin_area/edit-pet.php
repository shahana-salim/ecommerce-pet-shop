
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Edit pet</title>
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
        <a href="view-pet.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
                </a>
            <h1>Edit pet</h1>
        </header>
        <?php 
        include('../includes/connect.php');
        if(isset($_GET['pet_id']))
        $edit_id=($_GET['pet_id']);
        $get_data="SELECT * from `pets` WHERE pet_id=$edit_id";
        $result=mysqli_query($con,$get_data);
        $row=mysqli_fetch_assoc($result);
        $pet_title=$row['pet_title'];
        $pet_description=$row['pet_description'];
        // $pet_description = htmlspecialchars($row['pet_description']); this will also work
        $pet_keyword=$row['pet_keyword'];
        $pet_category_id=$row['pet_category_id'];
        $pet_image=$row['pet_image'];
        $pet_price=$row['pet_price'];
        $pet_stock=$row['stock'];

        // fetching category name
        $select_query="select * from `pet_categories` where pet_category_id=$pet_category_id";
        $result_query=mysqli_query($con,$select_query);
        $row=mysqli_fetch_assoc($result_query);
        $pet_category_title=$row['pet_category_title'];
        ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="pet-title">pet Title:</label>
                <input type="text" id="pet-title" name="pet-title"  value="<?php echo $pet_title ?>"required>
            </div>

            <div class="form-group">
                <label for="pet-description">pet Description:</label>
                <textarea id="pet-description" name="pet-description" rows="4"><?php echo $pet_description; ?></textarea>
            </div>
            <div class="form-group">
                <label for="pet-keyword">pet Keyword:</label>
                <input type="text" id="pet-keyword" name="pet-keyword"  value="<?php echo $pet_keyword ?>"required>
            </div>

            <div class="form-group">
                <label for="pet-category">Select Category:</label>
                <select id="pet-category" name="pet-category" required>
                    <option value="<?php echo $pet_category_id ?>"><?php echo $pet_category_title ?></option>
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
        <input type="file" id="pet-image" name="pet-image" accept="image/*">
        <div>
            <p style="font-size: 14px;">Current Image:</p>
            <img src="../images/<?php echo $pet_image ?>" class="image">
        </div>
        <!-- Hidden field to store the current image name -->
        <input type="hidden" name="current_image" value="<?php echo $pet_image; ?>">
        </div>

            <div class="form-group">
                <label for="pet-price">Price:</label>
                <input type="number" id="pet-price" name="pet-price"  value="<?php echo $pet_price ?>" required>
            </div>
            <div class="form-group">
                <label for="pet-stock">Stock:</label>
                <input type="number" id="pet-stock" name="pet-stock" min="0" value="<?php echo $pet_stock ?>" required>
            </div>

            <button type="submit" name="edit_pet" class="submit-button">Update</button>
        </form>
    </div>
</body>
</html>
<?php
if(isset($_POST['edit_pet'])){
    $pet_title = mysqli_real_escape_string($con, $_POST['pet-title']);
    $pet_description = mysqli_real_escape_string($con, $_POST['pet-description']);
    $pet_category = mysqli_real_escape_string($con, $_POST['pet-category']);
    $pet_price=$_POST['pet-price'];
    $pet_stock=$_POST['pet-stock'];
    $pet_keyword = mysqli_real_escape_string($con, $_POST['pet-keyword']);
    $pet_status='available';
   
    // Check if a new image is uploaded
    if (!empty($_POST['pet-image'])) {
        $pet_image=$_POST['pet-image'];
    } else {
        // If no new image is uploaded, retain the current image
        $pet_image = $_POST['current_image'];
    }
      if($pet_title=='' or $pet_description=='' or $pet_keyword=='' or $pet_category=='' or $pet_price==''  or $pet_stock==''){
        echo "<script>alert('please fill all the fields')</script>";
        exit();
        }
        else{
            $update_pets="update  `pets` set pet_title='$pet_title',pet_description='$pet_description',
            pet_keyword='$pet_keyword',pet_category_id='$pet_category',pet_image='$pet_image',
            pet_price='$pet_price',pet_date=NOW(),pet_status='$pet_status',stock='$pet_stock' where pet_id=$edit_id";
            $result_update=mysqli_query($con,$update_pets);
            if($result_query){
                 echo "<script>alert('successfully updated the pet')</script>";
                 echo "<script>window.open('view-pet.php','_self')</script>";
                }
             }
        }

?>