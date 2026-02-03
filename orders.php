<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT o.id AS OrderID, 
               o.user_id, u.username, 
               o.product_id, p.name AS ProductName, 
               o.quantity, p.price
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN products p ON o.product_id = p.id
        ORDER BY o.id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Orders Management</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        background: #f2f2f2;
        padding: 20px;
    }
    .orders-box {
        background: #fff;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    h3 {
        color: #4CAF50;
        margin-bottom: 20px;
        text-align: center;
    }
    .btn-add {
        background-color: #4CAF50;
        color: #fff;
        border-radius: 25px;
        font-weight: bold;
        padding: 8px 16px;
        margin-bottom: 15px;
        text-decoration: none;
    }
    .btn-add:hover {
        background-color: #43a047;
        color: #fff;
    }
    a.action-link {
        margin-right: 5px;
    }
    table th, table td {
        vertical-align: middle !important;
    }
</style>
</head>
<body>

<div class="nav-buttons">
    <a href="admin_home.php" class="btn btn-sm btn-success">Home</a>
    <a href="users.php" class="btn btn-sm btn-success">Users</a>
    <a href="products.php" class="btn btn-sm btn-success">Products</a>
    <a href="orders.php" class="btn btn-sm btn-success">Orders</a>
    <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
</div>


    <h3>Orders Management</h3>

    <a href="order_add.php" class="btn-add">➕ Add Order</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-success">
                <tr>
                    <th>Order ID</th>
                    <th>User</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            while ($row = mysqli_fetch_assoc($result)) { 
                $total = $row['quantity'] * $row['price'];
            ?>
                <tr>
                    <td><?php echo $row['OrderID']; ?></td>
                    <td><?php echo $row['username']; ?></td>
                    <td><?php echo $row['ProductName']; ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>$<?php echo $row['price']; ?></td>
                    <td>$<?php echo $total; ?></td>
                    <td>
                        <a href="order_edit.php?id=<?php echo $row['OrderID']; ?>" class="action-link btn btn-sm btn-warning">Edit</a>
                        <a href="order_delete.php?id=<?php echo $row['OrderID']; ?>" onclick="return confirm('Delete this order?');" class="action-link btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
