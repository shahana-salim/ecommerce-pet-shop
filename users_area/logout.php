<?php
// session_start();
// session_unset();
// session_destroy();
// echo "<script>window.open('../home-page.php','_self')</script>";
?>
<?php
// session_start();

// Check if the user is logged in
// if (isset($_SESSION['user_email'])) {
    // Unset user session variable
//     unset($_SESSION['user_email']);
// }

// Redirect to the user login page
// echo "<script>window.open('../home-page.php','_self')</script>";
// ?>
<?php
session_start();

// Check if the user is logged in
if (isset($_SESSION['user_id'])) {
    // Unset user session variables
    unset($_SESSION['user_id']);
    unset($_SESSION['user_email']);
}

// Redirect to the user login page or home page
echo "<script>window.open('../home-page.php','_self')</script>";
?>
