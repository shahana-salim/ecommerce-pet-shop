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
    <title>About</title>
    <style>
        #about {
    background-color: #ffffff; /* Changed to white for a softer look */
    padding: 20px;
    margin: 20px auto;
    max-width: 800px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

#about h2 {
    color: #333;
    text-align: center; /* Center the main heading */
    font-size: 2em;
    margin-bottom: 10px;
}

#about h3 {
    color: #333;
    font-size: 1.5em;
    margin-top: 20px;
}

#about p {
    color: #555;
    line-height: 1.6;
    margin: 10px 0;
}

#about strong {
    color: #e74c3c;
}
 
     </style>
</head>
<body> 
<section id="about" >
    <h2>About Us</h2>
    <p>Welcome to <strong>PetsWorld</strong>—your one-stop shop for all things pet-related! We are passionate about pets and dedicated to providing the best products and services for your furry friends.</p>

    <h3>Our Mission</h3>
    <p>At PetsWorld, our mission is to enhance the lives of pets and their owners by offering a wide range of high-quality products and resources. We believe that every pet deserves the best care, love, and attention, and we strive to make that accessible to everyone.</p>

    <h3>Our Story</h3>
    <p>Founded in [2024], PetsWorld started as a small local shop with a big dream—to create a community for pet lovers. Over the years, we have grown into a comprehensive online store, providing pet owners with everything from food and toys to grooming supplies and health products. Our team is made up of pet enthusiasts who understand the unique needs of each pet, ensuring that we only offer the best for your companions.</p>

    <h3>Our Products</h3>
    <p>We take pride in curating a diverse selection of products that cater to various pets, including dogs, cats, birds, and small animals. Our inventory is carefully chosen based on quality, safety, and affordability, so you can shop with confidence knowing your pet is receiving the best.</p>

    <h3>Our Team</h3>
    <p>Our dedicated team of pet lovers is here to help you with any questions or concerns you may have. Whether you’re looking for product recommendations or need advice on pet care, we’re just a message away. We understand that pets are family, and we are committed to supporting you every step of the way.</p>

    <h3>Join Our Community</h3>
    <p>We invite you to join the PetsWorld community! Follow us on social media for the latest updates, promotions, and tips on pet care. Share your pet stories with us—we love to hear from fellow pet owners!</p>

    <p>Thank you for choosing PetsWorld. Together, let’s make the world a better place for our furry friends!</p>

</section>
</body>
</html>