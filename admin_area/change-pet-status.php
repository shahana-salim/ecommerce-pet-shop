<?php
include('../includes/connect.php');

if (isset($_GET['pet_id']) && isset($_GET['status'])) {
    $pet_id = $_GET['pet_id'];
    $status = $_GET['status'];
    
    // Update the pet's status
    $update_pet_status = "UPDATE `pets` SET pet_status='$status',stock=0 WHERE pet_id=$pet_id";
    $result_pet = mysqli_query($con, $update_pet_status);
    
    if ($result_pet) {
        echo "<script>alert('Status updated successfully')</script>";
        echo "<script>window.open('view-pet.php','_self')</script>";
    } else {
        echo "<script>alert('Error updating pet status')</script>";
    }
}
?>
