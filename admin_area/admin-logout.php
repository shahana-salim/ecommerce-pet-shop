<?php
// session_start();
// session_unset();
// session_destroy();
// echo "<script>window.open('admin-login.php','_self')</script>";
?>
<?php
session_start();

// Check if the admin is logged in
if (isset($_SESSION['admin_email'])) {
    session_unset();
    session_destroy();

}
echo "<script>window.open('../users_area/user_login.php','_self')</script>";
?>
