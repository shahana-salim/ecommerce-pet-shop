<?php
include('../includes/connect.php');

if (isset($_GET['pet_category_id']) && isset($_GET['status'])) {
    $pet_category_id = $_GET['pet_category_id'];
    $status = $_GET['status'];
    
    // Update the pet's status
    $update_pet_category_status = "UPDATE `pet_categories` SET pet_category_status='$status' WHERE pet_category_id=$pet_category_id";
    $result_pet_category = mysqli_query($con, $update_pet_category_status);
    
    if ($result_pet_category) {
        echo "<script>alert('Status updated successfully')</script>";
        echo "<script>window.open('view-pet-categories.php','_self')</script>";
    } else {
        echo "<script>alert('Error updating status')</script>";
    }
}
?>
