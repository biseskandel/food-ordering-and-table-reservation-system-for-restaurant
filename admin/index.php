<?php include('partials/menu.php'); ?>
<?php include('../config/constants.php'); ?>

<?php
// Ensure database connection exists before using it
if (!isset($conn) || !$conn) {
    die("Database connection error.");
}

// Initialize default values
$count = $count2 = $order_count = $user_count = 0;
$total_revenue = 0;

// Get total categories
$sql = "SELECT COUNT(*) AS count FROM tbl_category";
$res = mysqli_query($conn, $sql);
if ($res) {
    $row = mysqli_fetch_assoc($res);
    $count = $row['count'];
}

// Get total food items
$sql2 = "SELECT COUNT(*) AS count FROM tbl_food";
$res2 = mysqli_query($conn, $sql2);
if ($res2) {
    $row2 = mysqli_fetch_assoc($res2);
    $count2 = $row2['count'];
}

// Get total orders
$sql3 = "SELECT COUNT(*) AS count FROM tbl_order";
$res3 = mysqli_query($conn, $sql3);
if ($res3) {
    $row3 = mysqli_fetch_assoc($res3);
    $order_count = $row3['count'];
}

// Get total users
$sql4 = "SELECT COUNT(*) AS count FROM users";
$res4 = mysqli_query($conn, $sql4);
if ($res4) {
    $row4 = mysqli_fetch_assoc($res4);
    $user_count = $row4['count'];
}

// Get total revenue from delivered orders
$sql5 = "SELECT SUM(total) AS total_revenue FROM tbl_order WHERE status='Delivered'";
$res5 = mysqli_query($conn, $sql5);
if ($res5) {
    $row5 = mysqli_fetch_assoc($res5);
    $total_revenue = $row5['total_revenue'] ?? 0;
}
?>

<!-- Main Content -->
<div class="main-content">
    <div class="wrapper">
        <h1>Dashboard</h1>
        <br><br>

        <div class="row">
            <div class="col dashboard-box text-center">
                <h1><?php echo $count; ?></h1>
                <p>Categories</p>
            </div>

            <div class="col dashboard-box text-center">
                <h1><?php echo $count2; ?></h1>
                <p>Foods</p>
            </div>

            <div class="col dashboard-box text-center">
                <h1><?php echo $order_count; ?></h1>
                <p>Total Orders</p>
            </div>

            <div class="col dashboard-box text-center">
                <h1><?php echo $user_count; ?></h1>
                <p>Total Users</p>
            </div>

            <div class="col dashboard-box text-center">
                <h1>₹<?php echo $total_revenue; ?></h1>
                <p>Revenue Generated</p>
            </div>
        </div>
    </div>
</div>

<?php include('partials/footer.php'); ?>