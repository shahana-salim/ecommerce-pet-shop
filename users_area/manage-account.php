<?php
include('../includes/connect.php');
// session_start();
include('../includes/check-user-status.php');
if(isset($_GET['manage_account'])){
    $user_email=$_SESSION['user_email'];
    $select_query="select * from `user_table` where user_email='$user_email'";
    $result_query=mysqli_query($con,$select_query);
    $row_fetch=mysqli_fetch_assoc($result_query);
    $user_id=$row_fetch['user_id'];
    $user_name=$row_fetch['user_name'];
    $user_email=$row_fetch['user_email'];
    if(isset($_POST['submit'])){
        $update_id=$user_id;
        $user_name=$_POST['full_name'];
        $user_email=$_POST['email'];

        // update query
        $update_data="update `user_table` set user_name='$user_name',user_email='$user_email' where user_id=$update_id";
        $result_query_update=mysqli_query($con,$update_data);
        if($result_query_update){
            echo "<script>alert('Data updated successfully')</script>";
        }
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Account</title>
    <link rel="stylesheet" href="manage-account.css">
<script>
      function validateEmail(event) {
            const email = document.getElementById('email').value;
            const emailError = document.getElementById('email-error');

            // Regular expression to ensure email ends with @gmail.com
            const regex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

            if (!regex.test(email)) {
                emailError.textContent = 'Please enter a valid Gmail address.';
                if (event) event.preventDefault(); // Prevent form submission if email is invalid
            } else {
                emailError.textContent = '';
            }
        }

        // Attach the validateEmail function to the form submission
        window.onload = function() {
            const form = document.querySelector('form');
            form.addEventListener('submit', validateEmail);
        };
      
    </script>
</head>
<body>
    <main class="main-content">
        <header>
            <h1>Manage Account</h1>
        </header>
        <div class="edit-account-container">
            <form action="" method="post">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo $user_name ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email"  value="<?php echo $user_email ?>" >
                    <p id="email-error" style="color: red;"></p> <!-- Email error message -->
                </div>
               
                <button type="submit" name="submit">Save Details</button>
            </form>
        </div>
    </main>
</body>
</html>
