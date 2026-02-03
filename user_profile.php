<?php
session_start();
include("config.php");

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    if (!empty($_POST['password'])) {
        $newpass_hashed = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$newpass_hashed' WHERE username='$username'");
    }
    header("Location: user_profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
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
        .btn-update {
            background-color: #4CAF50;
            color: white;
        }
        .btn-update:hover {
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
            <h2>My Profile</h2>

            <div class="card shadow-sm p-4 mb-4">
                <h4>Profile Details</h4>
                <table class="table table-bordered mt-3">
                    <tr><th>User ID</th><td><?php echo $row['id']; ?></td></tr>
                    <tr><th>Username</th><td><?php echo $row['username']; ?></td></tr>
                    <tr><th>Role</th><td><?php echo $row['role']; ?></td></tr>
                </table>
            </div>

            <div class="card shadow-sm p-4">
                <h4>Update Password</h4>
                <form method="post" class="mt-3">
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Enter new password">
                        <small class="text-muted">Leave empty if no change</small>
                    </div>
                    <button type="submit" name="update" class="btn btn-update">Update</button>
                </form>
            </div>

            <a href="user_home.php" class="btn btn-secondary mt-4">⬅ Back to Home</a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
