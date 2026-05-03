
<?php
include('../includes/connect.php');
session_start();

if (!isset($_SESSION['user_email'])) {
    include('user_login.php');
} else {
    // Assuming you want to pass user_id to checkout.php
    $user_id = $_SESSION['user_id']; // Or however you store user_id
    if ($user_id) {
        echo "<script>window.open('checkout.php?user_id=" . $user_id . "', '_self');</script>";
    } else {
        echo "<script>alert('User ID not found.'); window.location.href='user_login.php';</script>";
    }
}
?>
