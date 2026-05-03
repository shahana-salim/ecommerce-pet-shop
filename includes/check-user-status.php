<?php
// session_start();
// include('../includes/connect.php');

// Check if the user is logged in
if (isset($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$email'";
    $result = mysqli_query($con, $select_query);
    $user_data = mysqli_fetch_assoc($result);

    // Check if the user is blocked
    if ($user_data['status'] === 'blocked') {
        session_unset();
        session_destroy();
        // unset($_SESSION['user_id']);
        // unset($_SESSION['user_email']);
        echo "<script>alert('Your account has been blocked. Please contact support.'); window.location.href='user_login.php';</script>";
        exit();
    }
}
?>
