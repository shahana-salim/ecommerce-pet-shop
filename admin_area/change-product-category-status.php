<?php
include('../includes/connect.php');

if (isset($_GET['product_category_id']) && isset($_GET['status'])) {
    $product_category_id = $_GET['product_category_id'];
    $status = $_GET['status'];
    
    // Update the product's status
    $update_product_category_status = "UPDATE `product_categories` SET product_category_status='$status' WHERE product_category_id=$product_category_id";
    $result_product_category = mysqli_query($con, $update_product_category_status);
    
    if ($result_product_category) {
        echo "<script>alert('Status updated successfully')</script>";
        echo "<script>window.open('view-product-categories.php','_self')</script>";
    } else {
        echo "<script>alert('Error updating status')</script>";
    }
}
?>
