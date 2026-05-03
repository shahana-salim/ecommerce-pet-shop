<?php
include('includes/connect.php');
session_start();
if (isset($_SESSION['user_email'])) {
    $email = $_SESSION['user_email'];
    $select_query = "SELECT * FROM `user_table` WHERE user_email='$email'";
    $result = mysqli_query($con, $select_query);
    $user_data = mysqli_fetch_assoc($result);

    // Check if the user is blocked
    if ($user_data['status'] === 'blocked') {
        // Log out the user
        session_unset();
        session_destroy();
        echo "<script>alert('Your account has been blocked. Please contact support.'); window.location.href='./users_area/user_login.php';</script>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
</head>
<body>
    <style>
     #contact {
    background-color: #f9f9f9; /* Light background for contrast */
    padding: 20px; /* Spacing around the content */
    margin: 20px auto; /* Centering the section */
    max-width: 800px; /* Maximum width for readability */
    border-radius: 8px; /* Rounded corners */
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
}

#contact h2 {
    color: #333; /* Darker color for main heading */
}

#contact h3 {
    color: #e74c3c; 
    margin-top: 20px; 
}

#contact p {
    color: #555; /* Dark grey for body text */
    line-height: 1.6; /* Increased line height for better readability */
    margin: 10px 0; /* Spacing above and below paragraphs */
}

 </style>
</body>
<section id="contact" class="container">
    <h2>Get In Touch!</h2>
    <p>We’d love to hear from you, and we’re here to help. Whether you have suggestions to enhance your shopping experience or specific product requests, we're eager to hear from you. Your input will help us improve and provide you with the best service.</p>

    <h3>Share Your Experience:</h3>
    <p>If you bought something and loved it, please send us your pictures! Follow us on Instagram: <strong>@PetsWorld</strong></p>
    <p>Your feedback and pictures will not only brighten our day but also inspire other shoppers (We often repost your styles on our story!).</p>

    <h3>Assistance and Returns:</h3>
    <p>If you encounter any issues while navigating our site or if you need assistance with a product purchase, don't hesitate to reach out.</p>

    <h3>Contact Information:</h3>
    <p>Connect with our Customer Support Team: <strong>+91 8882188858</strong></p>
    <p>Business Hours: <strong>10:00 AM – 6:00 PM</strong></p>
    <p>Business Days: <strong>Monday to Saturday</strong></p>
    <p>Email ID: <strong>care@petsworld.com</strong></p>

    <p>Thank you for choosing PetsWorld for your pet and product needs. We look forward to serving you and ensuring your shopping experience is exceptional.</p>
</section>
</html>