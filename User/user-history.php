
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// ✅ ตรวจสอบว่ามาจากหน้าไหน
$fromPage = isset($_GET['from']) ? $_GET['from'] : '';

$sql = "
    SELECT 
        o.order_ID,
        o.order_date,
        o.order_amount,
        s.order_status_name
    FROM TBL_order o
    INNER JOIN status s ON o.order_status_ID = s.order_status_ID
    WHERE o.customer_ID = ?
    ORDER BY o.order_date DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$stmt->bind_result($order_ID, $order_date, $order_amount, $order_status_name);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการสั่งซื้อ</title>
    <link rel="stylesheet" href="index.css"> 
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #fdf6ec; /* โทนน้ำตาลครีม */
            font-family: 'Prompt', sans-serif;
        }
        .main-container {
            width: 80%;
            margin: auto;
            background: #fff;
            border-radius: 18px;
            padding: 40px 50px;
            box-shadow: 0 6px 18px rgba(150, 100, 50, 0.15);
        }
        th {
            background-color: #dfaa75ff !important;
            color: #dfaa75ff;
            font-weight: 600;
        }
.table tbody tr {
    transition: all 0.3s ease;
    background-color: #dfaa75ff;
}

.table tbody tr:hover {
    background: linear-gradient(90deg, #dfaa75ff 0%, #dfaa75ff 100%);
    box-shadow: 0 4px 15px rgba(163, 114, 57, 0.25);
    transform: scale(1.02);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
}

/* เพิ่ม animation เงาแบบวิบวับเบาๆ */
.table tbody tr:hover td {
    position: relative;
}
.table tbody tr:hover td::after {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.3);
    box-shadow: 0 0 15px rgba(255, 222, 173, 0.6);
    animation: shimmer 1.2s infinite;
    z-index: 0;
}

/* keyframes วิบวับ */
@keyframes shimmer {
    0% { opacity: 0; transform: scale(0.95); }
    50% { opacity: 1; transform: scale(1.02); }
    100% { opacity: 0; transform: scale(0.95); }
}
        .btn-bread {
            background-color: #b48b68;
            color: #fff;
            border: none;
            transition: 0.3s;
        }
        .btn-bread:hover {
            background-color: #a27455;
        }
        .status {
            font-weight: 600;
            color: #b76b36;
        }
        @media (max-width: 768px) {
            .main-container {
                width: 100%;
                padding: 20px;
                border-radius: 0;
            }
        }
    </style>
</head>
<body class="py-10">

<div class="main-container">

    <div class="text-center mb-5">
        <i class="bi bi-journal-text text-5xl text-amber-700"></i>
        <h2 class="mt-2 text-amber-800 fw-semibold">ประวัติการสั่งซื้อของคุณ</h2>
        <p class="text-amber-600">ดูรายการสั่งซื้อทั้งหมดของคุณที่นี่ 🍪</p>
    </div>

    <div class="overflow-x-auto">
        <table class="table table-bordered text-center align-middle mb-0 table table-hover">
            <thead>
                <tr class=>
                    <th><i class="bi bi-hash me-1"></i> รหัสคำสั่งซื้อ</th>
                    <th><i class="bi bi-calendar3 me-1"></i> วันที่สั่งซื้อ</th>
                    <th><i class="bi bi-cash-stack me-1"></i> ยอดรวม (บาท)</th>
                    <th><i class="bi bi-hourglass-split me-1"></i> สถานะ</th>
                </tr>
            </thead>
            <tbody>
                    <?php
                    $hasData = false;
                    while ($stmt->fetch()):
                        $hasData = true;

                        // ✅ ตรวจสอบสถานะ แล้วกำหนดสีพื้นหลัง + สีตัวอักษร
                        switch ($order_status_name) {
                            case 'จัดส่งสำเร็จ':
                                $color = '#22c55e';
                                break;
                            case 'กำลังจัดส่ง':
                                $color = '#eab308';
                                break;
                            case 'ยกเลิกคำสั่งซื้อ':
                                $color = '#ef4444';
                                break;
                            default:
                                $color = '#f3f4f6'; // เทาเข้ม
                                break;
                        }
                    ?>
                    <tr onclick="window.location='user-history-detail.php?id=<?= $order_ID ?>'" class="">
                        <td><?= htmlspecialchars($order_ID) ?></td>
                        <td><?= htmlspecialchars($order_date) ?></td>
                        <td><?= number_format($order_amount, 2) ?></td>
                        <td class="status" style="background-color: <?= $bg ?>; color: <?= $color ?>; border-radius: 8px;"><?= htmlspecialchars($order_status_name) ?>
                        </td>
                    </tr>
                <?php endwhile; ?>

                <?php if (!$hasData): ?>
                    <tr><td colspan="4" class="py-4 text-amber-700">ยังไม่มีประวัติการสั่งซื้อ 🍞</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-5">
        <?php if ($fromPage === 'thankyou'): ?>
            <a href="index.php" class="btn btn-bread px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-house-door me-2"></i> กลับไปหน้าหลัก
            </a>
        <?php else: ?>
            <a href="user-info.php" class="btn btn-bread px-4 py-2 rounded-pill shadow-sm">
                <i class="bi bi-person-circle me-2"></i> กลับไปหน้าข้อมูลผู้ใช้
            </a>
        <?php endif; ?>
    </div>

    <footer class="text-center mt-6 text-amber-600">
        <p class="text-sm mb-0">© 2025 ร้าน Sugar Cloud | อบใหม่ทุกวันด้วยความใส่ใจ 🥖</p>
    </footer>

</div>

</body>
</html>



<?php
$stmt->close();
$conn->close();
?>
```
