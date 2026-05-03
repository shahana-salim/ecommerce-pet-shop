<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View product categories</title>
    <link rel="stylesheet" href="view-pet-categories.css">
    <link rel="stylesheet" href="add-button.css">
    <script type="text/javascript">
        function confirmStatusChange() {
            return confirm("Are you sure you want to change the status of this category?");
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
            <h1>All product categories</h1>
            <a href="insert-product-categories.php" class="add-button">Add Product Category</a>
        </header>
        <main>
            <table>
                <thead>
                    <tr>
                        <th>SI No</th>
                        <th>Category Title</th>
                        <th>Category Image</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                 include('../includes/connect.php');
                 $get_product_category="select * from `product_categories`";
                 $result=mysqli_query($con,$get_product_category);
                 $number=0;
                 while($row=mysqli_fetch_assoc($result)){
                    $product_category_id=$row['product_category_id'];
                    $product_category_title=$row['product_category_title'];
                    $product_category_image=$row['product_category_image'];
                    $product_category_status=$row['product_category_status'];
                    $number++;
                    ?>
                    <tr>
                        <td><?php echo $number; ?></td>
                        <td><?php echo $product_category_title; ?></td>
                        <td><img src='../images/<?php echo $product_category_image;?>' alt='Sample product category'></td>
                        <td><?php echo $product_category_status; ?></td>
                        <td>
                            <a href="edit-product-category.php?edit_product_category=<?php echo $product_category_id ?>" class="edit">Edit</a>
                            <?php if ($product_category_status == 'available') { ?>
                                <a href="change-product-category-status.php?product_category_id=<?php echo $product_category_id ?>&status=unavailable" onclick="return confirmStatusChange();" class="delete">Mark as Unavailable</a>
                            <?php } else { ?>
                                <a href="change-product-category-status.php?product_category_id=<?php echo $product_category_id ?>&status=available" onclick="return confirmStatusChange();" class="delete">Mark as Available</a>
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
