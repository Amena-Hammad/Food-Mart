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

$products = mysqli_query($conn, "SELECT id, name, price FROM products");

if (isset($_POST['order'])) {
    $product_id = $_POST['product_id'];
    $quantity   = $_POST['quantity'];

    $sql = "INSERT INTO orders (user_id, product_id, quantity)
            VALUES ('$user_id', '$product_id', '$quantity')";
    mysqli_query($conn, $sql);

    header("Location: user_order.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Place Order</title>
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
    .btn-order {
        background-color: #4CAF50;
        color: white;
    }
    .btn-order:hover {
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
            <h2>Place a New Order</h2>

            <div class="card shadow-sm p-4">
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Product:</label>
                        <select name="product_id" class="form-select" required>
                            <option value="">-- Select Product --</option>
                            <?php while ($p = mysqli_fetch_assoc($products)) { ?>
                                <option value="<?php echo $p['id']; ?>">
                                    <?php echo $p['name'] . " ($" . number_format($p['price'],2) . ")"; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Quantity:</label>
                        <input type="number" name="quantity" min="1" value="1" class="form-control" required>
                    </div>

                    <button type="submit" name="order" class="btn btn-order w-100">Place Order</button>
                </form>
            </div>

            <a href="user_order.php" class="btn btn-secondary mt-4">⬅ Back to My Orders</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
