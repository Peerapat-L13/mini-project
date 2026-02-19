<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}
date_default_timezone_set('Asia/Bangkok');

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// -----------------------------
// คำนวณวันที่
// ------------------------------
$today = date('Y-m-d');
$week_start = date('Y-m-d', strtotime('monday this week'));
$month_start = date('Y-m-01');

// -----------------------------
// ฟังก์ชันรวมยอด
// -----------------------------
function getTotal($conn, $query) {
    $result = $conn->query($query);
    if ($result && $row = $result->fetch_assoc()) {
        return $row['total'] ? $row['total'] : 0;
    }
    return 0;
}

// -----------------------------
// ยอดขายจาก TBL_order (เฉพาะที่ order_status_ID = 2 จัดส่งสำเร็จ)
// -----------------------------
$total_today = getTotal($conn, "
    SELECT SUM(order_amount) AS total 
    FROM TBL_order 
    WHERE order_status_ID = 2 
    AND DATE(order_date) = '$today'
");

$total_week = getTotal($conn, "
    SELECT SUM(order_amount) AS total 
    FROM TBL_order 
    WHERE order_status_ID = 2 
    AND DATE(order_date) BETWEEN '$week_start' AND '$today'
");

$total_month = getTotal($conn, "
    SELECT SUM(order_amount) AS total 
    FROM TBL_order 
    WHERE order_status_ID = 2 
    AND DATE(order_date) BETWEEN '$month_start' AND '$today'
");

// -----------------------------
// ออเดอร์ใหม่ (วันนี้)
// -----------------------------
$sql_orders = "
SELECT 
    o.order_ID, 
    c.customer_name, 
    c.customer_sname, 
    c.customer_email, 
    o.order_date, 
    o.order_amount,
    SUM(od.qty) AS total_qty
FROM TBL_order o
JOIN customer c ON o.customer_ID = c.customer_ID
JOIN order_detail od ON o.order_ID = od.order_id
WHERE DATE(o.order_date) = '$today'
GROUP BY o.order_ID, c.customer_name, c.customer_sname, c.customer_email, o.order_date, o.order_amount
ORDER BY o.order_date DESC";
$orders = $conn->query($sql_orders);
// -----------------------------
// สินค้าขายดี (Top 4)
// -----------------------------
$sql_top_products = "
SELECT p.product_id, p.product_name, p.product_image, SUM(od.qty) AS total_qty
FROM order_detail od
JOIN product p ON od.product_id = p.product_id
GROUP BY p.product_id, p.product_name, p.product_image
ORDER BY total_qty DESC
LIMIT 4";
$top_products = $conn->query($sql_top_products);
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Admin Home - Sugar Cloud</title>
<link rel="icon" type="image/png" href="../Picture/logo-title.png">
<link rel="stylesheet" href="index.css"> 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<script src="https://cdn.tailwindcss.com"></script>
<style>
    body { font-family: "Prompt", sans-serif; background-color: #f1eee7; color: #3b2f2f; }
    .navbar { background-color: #fffaf3; border-bottom: 3px solid #e0c9a6; }
    .summary-card {
        background-color: #fff5e6;
        border: 1px solid #e6c9a5;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: transform 0.2s;
    }
    .summary-card:hover { transform: scale(1.03); }
    .summary-card h3 { color: #a35c1d; }
    .section-title { border-left: 6px solid #a35c1d; padding-left: 10px; margin-bottom: 15px; }
    table th { background-color: #a36a3c !important; color: #fff !important; }
    table td { background-color: #fff; vertical-align: middle; }
    .card-product img { height: 180px; object-fit: cover; border-radius: 10px 10px 0 0; }
    .card-product { border: 1px solid #e6c9a5; border-radius: 10px; background-color: #fffdf8; }
    .card-product .card-body { background-color: #fdf5ef; }
</style>
</head>
<body>
    <?php include "menu.php"; ?>


<div class="container my-5">

    <h2 class="fw-bold mb-4">🏠 หลังร้าน <span style="color:#a35c1d;">Sugar Cloud</span></h2>

    <!-- ยอดขายรวม -->
    <div class="row mb-5">
        <div class="col-md-4">
            <div class="summary-card shadow-sm">
                <h3>ยอดขายวันนี้</h3>
                <p class="fs-4 fw-bold text-success"><?php echo number_format($total_today, 2); ?> ฿</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card shadow-sm">
                <h3>ยอดขายสัปดาห์นี้</h3>
                <p class="fs-4 fw-bold text-success"><?php echo number_format($total_week, 2); ?> ฿</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card shadow-sm">
                <h3>ยอดขายเดือนนี้</h3>
                <p class="fs-4 fw-bold text-success"><?php echo number_format($total_month, 2); ?> ฿</p>
            </div>
        </div>
    </div>

    <!-- ตารางออเดอร์ใหม่ -->
    <h4 class="section-title">📋 ออเดอร์ใหม่วันนี้</h4>
    <table class="table table-bordered table-striped shadow-sm">
        <thead>
            <tr>
                <th class = "text-center">รหัสออเดอร์</th>
                <th class = "text-center">ชื่อ</th>
                <th class = "text-center">อีเมล</th>
                <th class = "text-center">จำนวนที่สั่ง</th>
                <th class = "text-center">ยอดรวม</th>
                <th class = "text-center">วันที่สั่งซื้อ</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($orders && $orders->num_rows > 0): ?>
                <?php while ($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td class = "text-center"><?php echo $o['order_ID']; ?></td>
                    <td class = "text-center"><?php echo $o['customer_name']." ".$o['customer_sname']; ?></td>
                    <td class = "text-center"><?php echo $o['customer_email']; ?></td>
                    <td class = "text-center"><?php echo $o['total_qty']; ?></td>
                    <td class = "text-center"><?php echo number_format($o['order_amount'], 2); ?> ฿</td>
                    <td class = "text-center"><?php echo date('d/m/Y', strtotime($o['order_date'])); ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" class="text-center text-muted">ไม่มีออเดอร์ใหม่ในวันนี้</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- สินค้าขายดี -->
    <h4 class="section-title mt-5">🍪 สินค้าขายดี</h4>
    <div class="row">
        <?php if ($top_products && $top_products->num_rows > 0): ?>
            <?php while ($p = $top_products->fetch_assoc()): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card card-product shadow-sm">
                    <img src="<?php echo $base_url; ?>uploadimg/<?php echo $p['product_image']; ?>" class="card-img-top" alt="">
                    <div class="card-body text-center">
                        <h6 class="fw-bold text-brown"><?php echo $p['product_name']; ?></h6>
                        <p class="text-muted mb-0">ขายได้ <?php echo $p['total_qty']; ?> ชิ้น</p>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">ยังไม่มีข้อมูลการขาย</p>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
