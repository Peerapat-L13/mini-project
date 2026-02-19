
<?php
session_start();
include 'config.php';
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

// ✅ ถ้ายังไม่ล็อกอิน → กลับไปหน้า login
if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

// ถ้าไม่มี id → กลับไปหน้า history
if (!isset($_GET['id'])) {
    header("Location: user-history.php");
    exit;
}

$order_id = intval($_GET['id']);
$customer_id = $_SESSION['customer_id']; // คนที่ล็อกอินอยู่

// ✅ ดึงข้อมูลคำสั่งซื้อของลูกค้าคนนี้เท่านั้น
$sql_order = "SELECT o.*, s.order_status_name, c.customer_name, c.customer_sname, c.customer_phone, c.customer_address
              FROM TBL_order o
              JOIN status s ON o.order_status_ID = s.order_status_ID
              JOIN customer c ON o.customer_ID = c.customer_ID
              WHERE o.order_ID = $order_id AND o.customer_ID = $customer_id";

$result = $conn->query($sql_order);
$order = $result->fetch_assoc();

// ถ้าไม่พบคำสั่งซื้อหรือไม่ใช่ของลูกค้าคนนี้
if (!$order) {
    echo "<script>alert('ไม่พบคำสั่งซื้อของคุณ หรือคุณไม่มีสิทธิ์เข้าถึง'); window.location='user-history.php';</script>";
    exit;
}

// ✅ ดึงรายการสินค้าในออเดอร์
$sql_detail = "SELECT d.*, p.product_name, p.product_price
               FROM order_detail d
               JOIN product p ON d.product_id = p.product_id
               WHERE d.order_id = '$order_id'";
$result_detail = $conn->query($sql_detail);

if (!$result_detail) {
    die("SQL ผิดพลาด: " . $conn->error);
} elseif ($result_detail->num_rows === 0) {
    die("ไม่พบรายการสินค้าในคำสั่งซื้อ #$order_id<br>SQL: $sql_detail");
}

// ✅ คำนวณราคารวมก่อนส่วนลด
// ✅ คำนวณราคารวมก่อนส่วนลด + เก็บ cart_items
$total_before_discount = 0;
$cart_items = [];

while ($item = $result_detail->fetch_assoc()) {
    $sum = $item['qty'] * $item['price'];
    $total_before_discount += $sum;

    // เก็บสินค้าไว้ใช้ตรวจโปรโมชั่น
    $cart_items[] = [
        'product_id' => $item['product_id'],
        'qty'        => $item['qty'],
        'price'      => $item['price']
    ];
}

// reset pointer กลับไปจุดเริ่มต้นเพื่อเอาไปแสดงผลในตาราง
$result_detail->data_seek(0);


// ✅ ดึงส่วนลดจาก promotion (ถ้ามี)
$sql_promo = "SELECT * FROM promotion 
              WHERE active = 1 
              AND (product_id IN (
                    SELECT product_id FROM order_detail WHERE order_id = '$order_id'
                  ) OR promo_type = 'mix')";
$promo_result = $conn->query($sql_promo);

$discount_total = 0;
if ($promo_result && $promo_result->num_rows > 0) {
    while ($promo = $promo_result->fetch_assoc()) {
        $discount_total += floatval($promo['discount_amount']);
    }
}
$now = date('H:i:s');
$discount_total = 0;
$applied_promos = []; // เก็บชื่อโปรที่ได้

$sqlPromo = "SELECT * FROM promotion WHERE active = 1";
$promos = $conn->query($sqlPromo);

while ($promo = $promos->fetch_assoc()) {
    $valid = false;

    // ✅ เช็คตาม category
    if (!empty($promo['category_id'])) {
        $total_qty_in_category = 0;
        foreach ($cart_items as $item) {
            $cat_query = $conn->query("SELECT category_id FROM product WHERE product_id = " . $item['product_id']);
            $cat = $cat_query->fetch_assoc();
            if ($cat && $cat['category_id'] == $promo['category_id']) {
                $total_qty_in_category += $item['qty'];
            }
        }
        if ($total_qty_in_category >= $promo['required_qty']) {
            $valid = true;
        }
    }

    // ✅ เช็คตาม product
    elseif (!empty($promo['product_id'])) {
        foreach ($cart_items as $item) {
            if ($item['product_id'] == $promo['product_id'] && $item['qty'] >= $promo['required_qty']) {
                $valid = true;
            }
        }
    }

    // ✅ ถ้าโปรเป็นแบบ time → เช็คเวลา
    if ($valid && $promo['promo_type'] == 'time') {
        if ($now < $promo['start_time'] || $now > $promo['end_time']) {
            $valid = false;
        }
    }

    // ✅ ถ้าโปรใช้ได้
    if ($valid) {
        $discount_total += $promo['discount_amount'];
        $applied_promos[] = $promo['promo_name'] . " (−" . number_format($promo['discount_amount'],2) . " บาท)";
    }
}


// ✅ ยอดสุทธิจาก TBL_order
$order_total = floatval($order['order_amount']);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รายละเอียดคำสั่งซื้อ #<?= $order_id ?></title>
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #fdf6ec;
            font-family: 'Prompt', sans-serif;
        }
        .card {
            border: none;
            box-shadow: 0 3px 10px rgba(150, 100, 50, 0.15);
            border-radius: 15px;
        }
        .card-header {
            border-radius: 15px 15px 0 0 !important;
        }
        .bread-btn {
            background-color: #dbae80ff;
            border: none;
            transition: 0.3s;
        }
        .bread-btn:hover {
            background-color: #b48b68;
        }
        th {
            background-color: #f8ede3;
        }
    </style>
</head>
<body class="container py-5">

    <div class="text-center mb-5">
        <i class="bi bi-bag-heart-fill text-5xl text-amber-700"></i>
        <h2 class="mt-2 text-amber-800 text-[32px]">รายละเอียดคำสั่งซื้อ #<?= $order_id ?></h2>
        <p class="text-amber-600">ขอบคุณที่อุดหนุนร้านขนมปังของเรา 🍞</p>
    </div>

    <!-- ข้อมูลคำสั่งซื้อ -->
    <div class="card mb-4 bg-white">
        <div class="card-header bg-amber-600 text-white">
            <i class="bi bi-receipt-cutoff me-2"></i> ข้อมูลคำสั่งซื้อ
        </div>
        <div class="card-body text-amber-900 space-y-3">
            <p class="mb-0"><i class="bi bi-clipboard2-check me-2 text-amber-700"></i><strong>สถานะ:</strong> <?= htmlspecialchars($order['order_status_name']) ?></p>
            <p class="mb-0"><i class="bi bi-calendar3 me-2 text-amber-700"></i><strong>วันที่สั่งซื้อ:</strong> <?= htmlspecialchars($order['order_date']) ?></p>
            <p class="mb-0"><i class="bi bi-person-fill me-2 text-amber-700"></i><strong>ชื่อลูกค้า:</strong> <?= htmlspecialchars($order['customer_name']." ".$order['customer_sname']) ?></p>
            <p class="mb-0"><i class="bi bi-geo-alt-fill me-2 text-amber-700"></i><strong>ที่อยู่จัดส่ง:</strong> <?= htmlspecialchars($order['customer_address']) ?></p>
            <p class="mb-0"><i class="bi bi-telephone-fill me-2 text-amber-700"></i><strong>เบอร์โทร:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
        </div>
    </div>

    <!-- รายการสินค้า -->
    <div class="card mb-4 bg-white">
        <div class="card-header bg-amber-500 text-white">
            <i class="bi bi-basket2-fill me-2"></i> รายการสินค้า
        </div>
        <div class="card-body">
            <table class="table table-bordered align-middle text-amber-900">
                <thead>
                    <tr>
                        <th><i class="bi bi-cup-hot me-2"></i>สินค้า</th>
                        <th class="text-center">จำนวน</th>
                        <th class="text-end">ราคา/ชิ้น</th>
                        <th class="text-end">รวม</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = $result_detail->fetch_assoc()): 
                        $sum = $item['qty'] * $item['price'];
                    ?>
                    <tr class="hover:bg-amber-50">
                        <td><i class="bi bi-bag-fill me-2 text-amber-700"></i><?= htmlspecialchars($item['product_name']) ?></td>
                        <td class="text-center"><?= $item['qty'] ?></td>
                        <td class="text-end"><?= number_format($item['price'], 2) ?> บาท</td>
                        <td class="text-end text-amber-700 fw-bold"><?= number_format($sum, 2) ?> บาท</td>
                    </tr>
                    <?php endwhile; ?>
                <tr>
                    <td colspan="2" class="text-start text-muted">
                        <i class="bi bi-tag-fill text-success me-2"></i> 
                        โปรโมชั่นที่ใช้: <?= implode(", ", $applied_promos) ?>
                    </td>
                    <td class="text-end fw-semibold text-success">ส่วนลดโปรโมชั่น</td>
                    <td class="text-end text-success">−<?= number_format($discount_total, 2) ?> บาท</td>
                </tr>


                    <tr class="bg-amber-100 fw-bold">
                        <td colspan="3" class="text-end">ยอดสุทธิที่ต้องชำระ</td>
                        <td class="text-end text-amber-700"><?= number_format($order_total, 2) ?> บาท</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ปุ่มกลับ -->
<div class="text-center mt-4">
    <?php if (isset($_GET['from']) && $_GET['from'] === 'thankyou'): ?>
        <a href="index.php" class="btn bread-btn text-white px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-arrow-left-circle me-2"></i> กลับไปหน้าแรก
        </a>
    <?php else: ?>
        <a href="user-history.php" class="btn bread-btn text-white px-4 py-2 rounded-pill shadow-sm">
            <i class="bi bi-arrow-left-circle me-2"></i> กลับไปหน้าประวัติการสั่งซื้อ
        </a>
    <?php endif; ?>
</div>

    <footer class="text-center mt-5 text-amber-600">
        <p class="text-sm">© 2025 ร้าน Sugar Cloud | อบใหม่ทุกวันด้วยความใส่ใจ 🥖</p>
    </footer>
</body>
</html>

