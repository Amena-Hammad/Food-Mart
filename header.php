<?php
session_start();
if(!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role']; // 'admin' أو 'user'
$username = htmlspecialchars($_SESSION['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Nunito', sans-serif; background-color: #f5f6fa; }
        .navbar { background-color: #4CAF50; }
        .navbar a { color: white !important; font-weight: 500; }
        .navbar a:hover { text-decoration: underline; }
        footer { background: #333; color: white; padding: 20px 0; text-align: center; margin-top: 40px; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark px-4">
    <a class="navbar-brand" href="#">FoodMart</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <?php if($role == 'admin'): ?>
                <li class="nav-item"><a class="nav-link" href="admin_home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">Products</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">Orders</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="user_home.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="user_order.php">My Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="user_profile.php">Profile</a></li>
            <?php endif; ?>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        </ul>
    </div>
</nav>

<main class="container py-4">
