<?php
session_start();
include 'config.php';
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

// ถ้าไม่ได้ส่ง id มา กลับไปหน้าแรก
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$order_id = intval($_GET['id']);
$customer_id = $_SESSION['customer_id']; // คนที่ล็อกอินอยู่
$grand_total = isset($_GET['total']) ? floatval($_GET['total']) : 0;
$discount_total = isset($_GET['discount']) ? floatval($_GET['discount']) : 0;

// ✅ ดึงข้อมูลคำสั่งซื้อโดยตรวจว่าเป็นของลูกค้าคนนี้เท่านั้น
$sql_order = "SELECT o.*, c.customer_name, c.customer_sname, c.customer_phone, c.customer_address
              FROM TBL_order o
              JOIN customer c ON o.customer_ID = c.customer_ID
              WHERE o.order_ID = '$order_id' AND o.customer_ID = '$customer_id'";
$result_order = $conn->query($sql_order);

if ($result_order->num_rows == 0) {
    echo "<script>alert('ไม่พบคำสั่งซื้อของคุณ หรือไม่มีสิทธิ์เข้าถึงคำสั่งซื้อนี้'); window.location='index.php';</script>";
    exit;
}

$order = $result_order->fetch_assoc();

// ดึงรายการสินค้าในออเดอร์
$sql_detail = "SELECT d.*, p.product_name, p.product_price
               FROM order_detail d
               JOIN product p ON d.product_id = p.product_id
               WHERE d.order_id = '$order_id'";
$result_detail = $conn->query($sql_detail);
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ขอบคุณสำหรับการสั่งซื้อ</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="index.css"> 
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-gradient-to-br from-yellow-50 to-orange-100 min-h-screen flex items-center justify-center p-8 font-sans">

  <div class="w-full max-w-5xl bg-white shadow-2xl rounded-3xl p-10 border border-orange-200">
    <!-- ข้อความขอบคุณ -->
    <div class="text-center mb-10">
      <h2 class="text-4xl font-extrabold text-green-600 mb-2">ขอบคุณสำหรับการสั่งซื้อ!</h2>
      <p class="text-lg text-gray-700">หมายเลขคำสั่งซื้อของคุณคือ 
        <span class="font-bold text-orange-600">#<?= $order_id ?></span>
      </p>
    </div>

    <!-- ข้อมูลลูกค้า -->
    <div class="bg-orange-50 p-6 rounded-2xl mb-8 border border-orange-200 shadow-sm">
      <h3 class="text-2xl font-semibold text-orange-800 mb-4">📋 ข้อมูลลูกค้า</h3>
      <p class="text-gray-700 mb-1"><span class="font-medium">ชื่อผู้รับ:</span> <?= htmlspecialchars($order['customer_name']." ".$order['customer_sname']) ?></p>
      <p class="text-gray-700 mb-1"><span class="font-medium">ที่อยู่:</span> <?= htmlspecialchars($order['customer_address']) ?></p>
      <p class="text-gray-700"><span class="font-medium">เบอร์โทร:</span> <?= htmlspecialchars($order['customer_phone']) ?></p>
    </div>

    <!-- รายการสินค้า -->
    <div class="bg-white rounded-2xl border border-orange-200 shadow-lg overflow-hidden mb-8">
      <h3 class="bg-orange-400 text-white py-4 px-6 text-xl font-semibold"><i class="bi bi-box-seam"></i> รายการสินค้า</h3>
      <div class="overflow-x-auto">
        <table class="min-w-full text-lg">
          <thead class="bg-orange-100">
            <tr>
              <th class="py-3 px-6 text-left">สินค้า</th>
              <th class="py-3 px-6 text-center">จำนวน</th>
              <th class="py-3 px-6 text-center">ราคา/ชิ้น</th>
              <th class="py-3 px-6 text-right">รวม</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-orange-100">
            <?php
            $total = 0;
            $result_detail->data_seek(0); // reset pointer
            while ($item = $result_detail->fetch_assoc()):
                $sum = $item['qty'] * $item['price'];
                $total += $sum;
            ?>
              <tr class="hover:bg-orange-50">
                <td class="py-3 px-6 text-gray-700"><?= htmlspecialchars($item['product_name']) ?></td>
                <td class="py-3 px-6 text-center"><?= $item['qty'] ?></td>
                <td class="py-3 px-6 text-center"><?= number_format($item['price'], 2) ?> บาท</td>
                <td class="py-3 px-6 text-right font-medium text-orange-700"><?= number_format($sum, 2) ?> บาท</td>
              </tr>
            <?php endwhile; ?>
            <tr class="bg-orange-50 font-bold">
              <tr class="bg-green-50 font-semibold text-green-700">
                <td colspan="3" class="py-3 px-6 text-right">ส่วนลดโปรโมชั่น</td>
                <td class="py-3 px-6 text-right">-<?= number_format($discount_total, 2) ?> บาท</td>
              </tr>
              <tr class="bg-orange-50 font-bold">
                <td colspan="3" class="py-3 px-6 text-right">รวมทั้งหมด</td>
                <td class="py-3 px-6 text-right text-orange-600"><?= number_format($grand_total, 2) ?> บาท</td>
              </tr>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- ปุ่ม -->
    <div class="text-center space-x-4">
      <a href="index.php" 
         class="inline-block px-6 py-3 bg-orange-200 hover:bg-orange-300 text-orange-800 rounded-xl shadow transition">
        <i class="bi bi-house-door-fill"></i> กลับไปหน้าแรก
      </a>
      <a href="user-history-detail.php?id=<?= $order_id ?>&from=thankyou"
         class="inline-block px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-xl shadow transition">
        <i class="bi bi-clock-history"></i> ดูประวัติคำสั่งซื้อ
      </a>
    </div>
  </div>

</body>
</html>

