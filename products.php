<?php
session_start();
include("config.php");

// التأكد من أن المستخدم Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// جلب جميع المنتجات
$result = mysqli_query($conn, "SELECT * FROM products ORDER BY id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f6fa;
            font-family: 'Nunito', sans-serif;
        }
        .sidebar {
            height: 100vh;
            background-color: #4CAF50;
            color: white;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            display: block;
            margin: 15px 0;
            text-decoration: none;
            font-weight: 500;
        }
        .sidebar a:hover {
            text-decoration: underline;
        }
        .content {
            padding: 30px;
        }
        .card {
            border-radius: 15px;
        }
        .btn-add {
            background-color: #4CAF50;
            color: white;
            border-radius: 8px;
        }
        .btn-add:hover {
            background-color: #43a047;
        }
        img.product-img {
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 sidebar d-none d-md-block">
            <h3>Admin Panel</h3>
            <a href="admin_home.php">🏠 Home</a>
            <a href="users.php">👥 Users</a>
            <a href="products.php">🛒 Products</a>
            <a href="orders.php">📦 Orders</a>
            <a href="logout.php">🚪 Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 content">
            <h2 class="mb-4">Products Management</h2>

            <a href="product_add.php" class="btn btn-add mb-3">➕ Add Product</a>

            <div class="card p-3 shadow-sm">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td>$<?php echo $row['price']; ?></td>
                                <td><?php echo htmlspecialchars($row['description']); ?></td>
                                <td>
                                    <?php if(!empty($row['image'])) { ?>
                                        <img src="uploads/<?php echo $row['image']; ?>" width="60" class="product-img">
                                    <?php } ?>
                                </td>
                                <td>
                                    <a href="product_edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="product_delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
