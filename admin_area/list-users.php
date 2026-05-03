<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All users</title>
    <link rel="stylesheet" href="view-product.css">
    <script type="text/javascript">
        function confirmAction(action) {
            return confirm(`Are you sure you want to ${action} this user?`);
        }
    </script>
    <style>
        .no-orders {
            margin-top: 50px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="sidebar-header">
            <a href="admin-panel.php" class="sidebar-icon">
                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                </svg>
            </a>
            <h1>List of users</h1>
        </header>
        <main>
            <?php
            include('../includes/connect.php');
            $get_users = "SELECT * FROM `user_table`";
            $result = mysqli_query($con, $get_users);
            $row_count = mysqli_num_rows($result);
            
            if ($row_count == 0) {
                echo "<h2 class='no-orders'>No users exist</h2>";
            } else {
                echo "<table>
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>User name</th>
                        <th>User email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";
                
                $number = 0;
                while ($row_data = mysqli_fetch_assoc($result)) {
                    $user_id = $row_data['user_id'];
                    $user_name = $row_data['user_name'];
                    $user_email = $row_data['user_email'];
                    $user_status = $row_data['status']; 
                    $number++;

                    // Determine action based on user status
                    if ($user_status === 'blocked') {
                        $action = 'Unblock';
                        $link_action = 'unblock-user.php?unblock_user=' . $user_id;
                    } else {
                        $action = 'Block';
                        $link_action = 'block-user.php?block_user=' . $user_id;
                    }

                    echo "<tr>
                        <td>$number</td>
                        <td>$user_name</td>
                        <td>$user_email</td>
                        <td>
                            <a href='$link_action' onclick='return confirmAction(\"$action \");' class='block'>$action</a>
                        </td>
                    </tr>";
                }
                echo "</tbody></table>";
            }
            ?>
        </main>
    </div>
</body>
</html>
