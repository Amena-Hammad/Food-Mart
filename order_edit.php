<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

// جلب الطلب الحالي
$result = mysqli_query($conn, "SELECT * FROM orders WHERE id = $id");
$row = mysqli_fetch_assoc($result);

// جلب المستخدمين والمنتجات
$users    = mysqli_query($conn, "SELECT id, username FROM users");
$products = mysqli_query($conn, "SELECT id, name FROM products");

if (isset($_POST['update'])) {
    $user_id    = $_POST['user_id'];
    $product_id = $_POST['product_id'];
    $quantity   = $_POST['quantity'];

    $sql = "UPDATE orders SET
            user_id = '$user_id',
            product_id = '$product_id',
            quantity = '$quantity'
            WHERE id = $id";

    mysqli_query($conn, $sql);
    header("Location: orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

<!-- Navigation -->
<div class="mb-4">
    <a href="admin_home.php" class="btn btn-success btn-sm">Home</a>
    <a href="users.php" class="btn btn-success btn-sm">Users</a>
    <a href="products.php" class="btn btn-success btn-sm">Products</a>
    <a href="orders.php" class="btn btn-success btn-sm">Orders</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>

<h3>Edit Order</h3>

<div class="card p-4 shadow-sm" style="max-width: 600px;">
<form method="post">
    <div class="mb-3">
        <label class="form-label">User</label>
        <select name="user_id" class="form-select" required>
            <?php 
            mysqli_data_seek($users, 0); // إعادة المؤشر للبداية
            while ($u = mysqli_fetch_assoc($users)) { ?>
                <option value="<?php echo $u['id']; ?>" 
                    <?php if ($u['id'] == $row['user_id']) echo "selected"; ?>>
                    <?php echo $u['id']." - ".$u['username']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Product</label>
        <select name="product_id" class="form-select" required>
            <?php 
            mysqli_data_seek($products, 0); 
            while ($p = mysqli_fetch_assoc($products)) { ?>
                <option value="<?php echo $p['id']; ?>" 
                    <?php if ($p['id'] == $row['product_id']) echo "selected"; ?>>
                    <?php echo $p['id']." - ".$p['name']; ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" class="form-control" min="1" value="<?php echo $row['quantity']; ?>" required>
    </div>

    <button type="submit" name="update" class="btn btn-primary w-100">Update Order</button>
</form>
</div>

</body>
</html>
