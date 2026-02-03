<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
        .btn-view-orders {
            background-color: #4CAF50;
            color: white;
        }
        .btn-view-orders:hover {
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
            <h2 class="mb-4">User Dashboard</h2>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm p-3 text-center">
                        <h4>Profile</h4>
                        <p>Manage your personal information</p>
                        <a href="user_profile.php" class="btn btn-view-orders">Go to Profile</a>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="card shadow-sm p-3 text-center">
                        <h4>Orders</h4>
                        <p>View your past orders and track new ones</p>
                        <a href="user_order.php" class="btn btn-view-orders">View Orders</a>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm p-3 mt-3 text-center">
                <h4>Shop Now</h4>
                <p>Explore our products and place new orders</p>
                <a href="user_order_add.php" class="btn btn-view-orders">Go Shopping</a>
            </div>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
