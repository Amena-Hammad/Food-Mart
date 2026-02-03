<?php
include("header.php"); // يحمي الصفحة ويعرض الـ navbar
?>

<h1>Welcome, <?php echo $username; ?> 👋</h1>
<p>Explore our products and manage your orders.</p>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-3 text-center shadow-sm">
            <h4>Profile</h4>
            <p>Manage your personal information</p>
            <a href="user_profile.php" class="btn btn-success">Go to Profile</a>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3 text-center shadow-sm">
            <h4>Orders</h4>
            <p>View your past orders</p>
            <a href="user_order.php" class="btn btn-success">View Orders</a>
        </div>
    </div>
</div>

<div class="card p-3 mt-3 text-center shadow-sm">
    <h4>Shop Now</h4>
    <p>Explore products and place new orders</p>
    <a href="products.php" class="btn btn-success">Go Shopping</a>
</div>

<?php include("footer.php"); ?>
