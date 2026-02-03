<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM users WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if (!empty($password)) {
        $password_hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username='$username', password='$password_hashed', role='$role' WHERE id=$id";
    } else {
        $sql = "UPDATE users SET username='$username', role='$role' WHERE id=$id";
    }

    mysqli_query($conn, $sql);
    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>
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
    .btn-update {
        background-color: #4CAF50;
        color: white;
    }
    .btn-update:hover {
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
        <h3 class="mb-4">Edit User</h3>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($row['username']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current password">
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="admin" <?php if($row['role']=='admin') echo 'selected'; ?>>Admin</option>
                    <option value="user" <?php if($row['role']=='user') echo 'selected'; ?>>User</option>
                </select>
            </div>

            <button type="submit" name="update" class="btn btn-update w-100">Update User</button>
        </form>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
