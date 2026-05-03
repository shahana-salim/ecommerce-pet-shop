<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Pets</title>
    <link rel="stylesheet" href="view-product.css">
    <link rel="stylesheet" href="add-button.css">
    <script type="text/javascript">
        function confirmStatusChange() {
            return confirm("Are you sure you want to change the status this item?");
        }
    </script>
</head>
<body>
    <div class="container">
        <header class="sidebar-header">
            <a href="admin-panel.php" class="sidebar-icon">
                <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                </svg>
            </a>
            <h1>All Pets</h1>
            <a href="insert-pet.php" class="add-button">Add Pet</a>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>Pet Title</th>
                        <th>Pet Image</th>
                        <th>Pet Description</th>
                        <th>Pet Keyword</th>
                        <th>Pet Price</th>
                        <th>Total Sold</th>
                        <th>Status</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                include('../includes/connect.php');

                // Fetch pets along with total sold quantity from order_items
                $get_pets = "
                    SELECT p.*, 
                    COALESCE(SUM(CASE WHEN uo.order_status != 'canceled' THEN oi.quantity ELSE 0 END), 0) AS total_sold
                    FROM pets p
                    LEFT JOIN order_items oi ON p.pet_id = oi.item_id AND oi.item_type = 'pet'
                      LEFT JOIN user_orders uo ON oi.order_id = uo.order_id
                    GROUP BY p.pet_id
                ";
                //$get_pets="select * from `pets`";
                $result = mysqli_query($con, $get_pets);
                $number = 0;

                while ($row = mysqli_fetch_assoc($result)) {
                    $pet_id = $row['pet_id'];
                    $pet_title = $row['pet_title'];
                    $pet_descriptionn = $row['pet_description'];
                    $pet_description = nl2br(htmlspecialchars($pet_descriptionn));
                    $pet_keyword = $row['pet_keyword'];
                    $pet_image = $row['pet_image'];
                    $pet_price = $row['pet_price'];
                    $pet_status = $row['pet_status'];
                    $pet_stock = $row['stock'];
                    $total_sold = $row['total_sold'];
                    $number++;
                    ?>
                    <tr>
                        <td><?php echo $number; ?></td>
                        <td><?php echo $pet_title; ?></td>
                        <td><img src='../images/<?php echo $pet_image; ?>' alt='Sample pet'></td>
                        <td><?php echo $pet_description; ?></td>
                        <td><?php echo $pet_keyword; ?></td>
                        <td>₹<?php echo $pet_price; ?></td>
                        <td><?php echo $total_sold; ?></td>
                        <td><?php echo $pet_status; ?></td>
                        <td>
                        <?php 
                        if ($pet_stock == 0) { 
                        echo "<span style='color: red; font-weight: bold;'>Out of Stock</span>"; 
                        } else { 
                        echo $pet_stock; 
                        } 
                        ?>
                        </td>

                        <td>
                            <a href="edit-pet.php?pet_id=<?php echo $pet_id ?>" class="edit">Edit</a>
                           
                            <?php if ($pet_status == 'available') { ?>
                                <a href="change-pet-status.php?pet_id=<?php echo $pet_id ?>&status=unavailable" onclick="return confirmStatusChange();" class="delete">Mark as Unavailable</a>
                            <?php } else { ?>
                                <a href="change-pet-status.php?pet_id=<?php echo $pet_id ?>&status=available" onclick="return confirmStatusChange();" class="delete">Mark as Available</a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>
