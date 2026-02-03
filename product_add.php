<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add'])) {
    $name  = $_POST['name'];
    $price = $_POST['price'];
    $desc  = $_POST['description'];

    $imageName = "";

if (!empty($_FILES['image']['name'])) {
    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmpName, "uploads/" . $imageName);
}



   $sql = "INSERT INTO products (name, price, description, image)
        VALUES ('$name', '$price', '$desc', '$imageName')";



    mysqli_query($conn, $sql);
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Product</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background-color: #f5f6fa;
        font-family: 'Nunito', sans-serif;
    }
    .container {
        margin-top: 50px;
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
    .nav-links a {
        margin-right: 15px;
        text-decoration: none;
        font-weight: 500;
        color: #4CAF50;
    }
    .nav-links a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="container">

    <div class="nav-links mb-4">
        <a href="admin_home.php">Home</a>
        <a href="users.php">Users</a>
        <a href="products.php">Products</a>
        <a href="orders.php">Orders</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="card shadow p-4">
        <h3 class="mb-4">Add New Product</h3>

        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input type="text" name="price" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <input type="text" name="description" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button type="submit" name="add" class="btn btn-add w-100">Add Product</button>
        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
