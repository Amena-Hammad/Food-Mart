<?php
session_start();
include("config.php");

// إضافة مستخدم جديد عند الإرسال
if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // تشفير كلمة المرور
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_hashed', 'user')";
    mysqli_query($conn, $sql);

    // تحويل لصفحة login بعد التسجيل
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>FoodMart Register</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(120deg, #4CAF50, #81C784);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Nunito', sans-serif;
        }
        .login-box {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            padding: 40px;
        }
        .login-box h2 {
            font-weight: 700;
            margin-bottom: 15px;
            text-align: center;
        }
        .login-box p {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 15px;
        }
        .btn-login {
            background: #4CAF50;
            color: #fff;
            border-radius: 30px;
            padding: 10px;
            font-weight: bold;
        }
        .btn-login:hover {
            background: #43a047;
        }
        .text-center a {
            color: #4CAF50;
            font-weight: bold;
            text-decoration: none;
        }
        .text-center a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Register 🍏</h2>
    <p>Create a new account</p>

    <form method="post">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        <button type="submit" name="register" class="btn btn-login w-100">Register</button>
    </form>

    <div class="text-center mt-4">
        <small class="text-muted">Already have an account?</small>
        <a href="login.php"> Login</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
