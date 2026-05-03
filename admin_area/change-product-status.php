<?php
include('../includes/connect.php');

if (isset($_GET['product_id']) && isset($_GET['status'])) {
    $product_id = $_GET['product_id'];
    $status = $_GET['status'];
    
    // Update the product's status
    $update_product_status = "UPDATE `products` SET product_status='$status',stock=0 WHERE product_id=$product_id";
    $result_product = mysqli_query($con, $update_product_status);
    
    if ($result_product) {
        echo "<script>alert('Status updated successfully')</script>";
        echo "<script>window.open('view-product.php','_self')</script>";
    } else {
        echo "<script>alert('Error updating product status')</script>";
    }
}
?>
