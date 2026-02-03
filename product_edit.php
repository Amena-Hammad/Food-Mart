<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];

    if (!empty($_FILES['image']['name'])) {
    $imageName = $_FILES['image']['name'];
    $tmpName   = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmpName, "uploads/" . $imageName);
    } else {
        $imageName = $row['image'];
    }



    $sql = "UPDATE products SET
        name='$name',
        price='$price',
        description='$desc',
        image='$imageName'
        WHERE id=$id";

    mysqli_query($conn, $sql);
    header("Location: products.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f2f2;
        }
        .edit-box {
            background: #fff;
            border-radius: 15px;
            padding: 30px;
            max-width: 600px;
            margin: 50px auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        .edit-box h3 {
            text-align: center;
            margin-bottom: 25px;
            color: #4CAF50;
        }
        .form-control {
            border-radius: 10px;
        }
        .btn-update {
            background-color: #4CAF50;
            color: #fff;
            border-radius: 30px;
            font-weight: bold;
        }
        .btn-update:hover {
            background-color: #43a047;
        }
        .current-img {
            margin-bottom: 15px;
        }
        a.back-link {
            display: inline-block;
            margin-top: 15px;
            color: #4CAF50;
            text-decoration: none;
        }
        a.back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="edit-box">
    <h3>Edit Product</h3>

    <form method="post" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="text" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" name="description" class="form-control" value="<?php echo $row['description']; ?>" required>
        </div>

        <div class="mb-3 current-img">
            <label class="form-label">Current Image</label><br>
            <img src="<?php echo $row['image']; ?>" width="120" class="img-thumbnail">
        </div>

        <div class="mb-3">
            <label class="form-label">New Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" name="update" class="btn btn-update w-100">Update Product</button>
    </form>

    <a href="products.php" class="back-link">⬅ Back to Products</a>
</div>

</body>
</html>
