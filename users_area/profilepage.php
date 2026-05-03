<?php
  include('../includes/connect.php');
session_start(); 
if(!isset($_SESSION['user_email'])){
    include('user_login.php');
}
else{
      echo "<script>window.open('user-profile.php','_self')</script>";
}
?>