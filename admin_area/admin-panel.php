<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="admin-panel.css">
</head>
<body>
    <div class="container">
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <nav>
                <ul>
                    <li><a href="insert-pet.php">Insert Pets</a></li>
                    <li><a href="view-pet.php">Manage Pets</a></li>
                    <li><a href="insert-product.php">Insert Products</a></li>
                    <li><a href="view-product.php">Manage Products</a></li>
                    <li><a href="insert-pet-categories.php">Insert Pet categories</a></li>
                    <li><a href="view-pet-categories.php">Manage Pet Categories</a></li>
                    <li><a href="insert-product-categories.php">Insert Product Categories</a></li>
                    <li><a href="view-product-categories.php">Manage Product Categories</a></li>
                    <li><a href="all-orders.php">All Orders</a></li>
                    <li><a href="all-payments.php">All Payments</a></li>
                    <li><a href="list-users.php">List Users</a></li>
                </ul>
            </nav>
        </aside>
        <main class="main-content">
            <header>
                <h1>Dashboard</h1>  
                    
                <div class="user-info">
                    <span>Welcome, Admin</span>
                    <a href="admin-logout.php" class="logout">Logout</a>
                </div>
            </header>
               
            </section>
        </main>
    </div>
</body>
</html>
