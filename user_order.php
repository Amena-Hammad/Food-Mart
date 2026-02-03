<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$res = mysqli_query($conn, "SELECT id FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($res);
$user_id = $user['id'];

$sql = "SELECT o.id, o.quantity, p.name, p.price
        FROM orders o
        JOIN products p ON o.product_id = p.id
        WHERE o.user_id = $user_id
        ORDER BY o.id DESC";

$orders = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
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
        }
        .btn-add:hover {
            background-color: #43a047;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

       <!-- Sidebar -->
        <div class="col-md-3 sidebar d-none d-md-block">
            <h3>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h3>
            <a href="user_home.php">🏠 Home</a>
            <a href="user_profile.php">👤 My Profile</a>
            <a href="user_order.php">📦 My Orders</a>
            <a href="logout.php">🚪 Logout</a>
        </div>


        <!-- Main Content -->
        <div class="col-md-9 content">
            <h2>My Orders</h2>

            <a href="user_order_add.php" class="btn btn-add mb-3">➕ Place New Order</a>

            <div class="card shadow-sm p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-success">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price per Unit</th>
                                <th>Total Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $count = 1;
                            while ($row = mysqli_fetch_assoc($orders)) { 
                                $total = $row['quantity'] * $row['price'];
                            ?>
                                <tr>
                                    <td><?php echo $count++; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['quantity']; ?></td>
                                    <td>$<?php echo number_format($row['price'],2); ?></td>
                                    <td>$<?php echo number_format($total,2); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="user_home.php" class="btn btn-secondary mt-4">🏠 Back to Home</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
