<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Items</title>
    <link rel="stylesheet" href="view-product.css">
</head>
<body>
    <div class="container">
        <header class="sidebar-header">
            <a href="all-orders.php" class="sidebar-icon">
            <svg width="24px" height="24px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7071 4.29289C12.0976 4.68342 12.0976 5.31658 11.7071 5.70711L6.41421 11H20C20.5523 11 21 11.4477 21 12C21 12.5523 20.5523 13 20 13H6.41421L11.7071 18.2929C12.0976 18.6834 12.0976 19.3166 11.7071 19.7071C11.3166 20.0976 10.6834 20.0976 10.2929 19.7071L3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929L10.2929 4.29289C10.6834 3.90237 11.3166 3.90237 11.7071 4.29289Z" fill="#000000"></path>
                    </svg>
            </a>
            <h1>Ordered Items</h1>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>Item Title</th>
                        <th>Item Image</th>
                        <th>Item Description</th>
                        <th>Amount</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                include('../includes/connect.php');

                // Get the order_number from the URL
                if (isset($_GET['order_id'])) {
                    $order_id = intval($_GET['order_id']);
                    $get_orders = "SELECT * FROM `order_items` WHERE order_id = $order_id";

                    $result = mysqli_query($con, $get_orders);
                    $number = 0;
                    ?>
                    
                            <?php while ($row = mysqli_fetch_assoc($result)) {
                                $number++;
                                $item_title = htmlspecialchars($row['item_title']);
                                $item_descriptionn = $row['item_description'];
                                $item_description = nl2br(htmlspecialchars($item_descriptionn));
                                $item_image = htmlspecialchars($row['item_image']);
                                $item_price =$row['item_price'];
                                $quantity = intval($row['quantity']);
                                $total_amount = $item_price * $quantity; // Calculate total amount
                            ?>
                            <tr>
                                <td><?php echo $number; ?></td>
                                <td><?php echo $item_title; ?></td>
                                <td><img src='../images/<?php echo $item_image; ?>' alt='<?php echo htmlspecialchars($item_title); ?>'></td>
                                <td><?php echo $item_description; ?></td>
                                <td><?php echo $total_amount; ?></td> 
                                <td><?php echo $quantity; ?></td>
                            </tr>
                         <?php } ?>
                    </tbody>
            </table>
        </main>
     </div>
</body>
</html>
<?php
}
?>