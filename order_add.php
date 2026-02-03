<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$users    = mysqli_query($conn, "SELECT id, username FROM users");
$products = mysqli_query($conn, "SELECT id, name FROM products");

if (isset($_POST['add'])) {
    $user_id    = $_POST['user_id'];
    $product_id = $_POST['product_id'];
    $quantity   = $_POST['quantity'];

    $sql = "INSERT INTO orders (user_id, product_id, quantity)
            VALUES ('$user_id','$product_id','$quantity')";

    mysqli_query($conn, $sql);
    header("Location: orders.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Order</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: #f2f2f2;
        padding: 20px;
    }
    .form-box {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        max-width: 500px;
        margin: auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    h3 {
        color: #4CAF50;
        text-align: center;
        margin-bottom: 25px;
    }
    .btn-add {
        background-color: #4CAF50;
        color: #fff;
        border-radius: 25px;
        font-weight: bold;
        padding: 8px 16px;
    }
    .btn-add:hover {
        background-color: #43a047;
        color: #fff;
    }
    .nav-links {
        margin-bottom: 20px;
        text-align: center;
    }
</style>
</head>
<body>

<div class="d-flex justify-content-center mb-4 gap-2">
    <a href="admin_home.php" class="btn btn-outline-success btn-sm">Home</a>
    <a href="users.php" class="btn btn-outline-success btn-sm">Users</a>
    <a href="products.php" class="btn btn-outline-success btn-sm">Products</a>
    <a href="orders.php" class="btn btn-outline-success btn-sm">Orders</a>
    <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
</div>


    <h3>Add New Order</h3>

    <form method="post">
        <div class="mb-3">
            <label for="user_id" class="form-label">User</label>
            <select name="user_id" id="user_id" class="form-select" required>
                <option value="">-- Select User --</option>
                <?php mysqli_data_seek($users, 0); while ($u = mysqli_fetch_assoc($users)) { ?>
                    <option value="<?php echo $u['id']; ?>">
                        <?php echo $u['id']." - ".$u['username']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="product_id" class="form-label">Product</label>
            <select name="product_id" id="product_id" class="form-select" required>
                <option value="">-- Select Product --</option>
                <?php mysqli_data_seek($products, 0); while ($p = mysqli_fetch_assoc($products)) { ?>
                    <option value="<?php echo $p['id']; ?>">
                        <?php echo $p['id']." - ".$p['name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" id="quantity" class="form-control" min="1" value="1" required>
        </div>

        <div class="text-center">
            <input type="submit" name="add" value="Add Order" class="btn btn-add">
        </div>
    </form>

</div>

</body>
</html>
