<?php
session_start();
include("config.php");

// التأكد من أن المستخدم Admin
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// الحصول على معرف المستخدم للحذف
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // تحويل المعرف إلى رقم صحيح لأمان أكبر

    // منع حذف المستخدم الحالي الذي مسجل الدخول
    if ($_SESSION['username'] == mysqli_fetch_assoc(mysqli_query($conn, "SELECT username FROM users WHERE id=$id"))['username']) {
        echo "You cannot delete the currently logged-in user!";
        exit();
    }

    mysqli_query($conn, "DELETE FROM users WHERE id=$id");
}

header("Location: users.php");
exit();
?>
