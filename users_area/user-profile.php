<?php
include('../includes/connect.php');
session_start();
include('../includes/check-user-status.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="user-profile.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="../home-page.php" class="sidebar-icon">
                    <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#ffffff"></path>
                    </svg>
                </a>
                <h2>Profile Menu</h2>
            </div>
            <ul>
                <li><a href="user-profile.php?my_orders">My Orders</a></li>
                <li><a href="user-profile.php?manage_account">Manage Account</a></li>
                <li><a href="user-profile.php?manage_password">Manage password</a></li>
                <!-- <li><a href="user-profile.php?delete_account">Delete Account</a></li> -->
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <?php
            if (isset($_GET['manage_account'])) {
                include('manage-account.php');
            }
            if (isset($_GET['manage_password'])) {
                include('manage-password.php');
            }
            if (isset($_GET['my_orders'])) {
                include('my-orders.php');
            }
            ?>
        </main>
    </div>
</body>
</html>
