<?php
session_start();
include 'config.php';
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header("Location: basket.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];
date_default_timezone_set("Asia/Bangkok");  

$total = 0;
$cart_items = [];

if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM product WHERE product_id IN ($ids)";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['product_id']];
        $row['qty'] = $qty;
        $row['sum'] = $row['product_price'] * $qty;
        $cart_items[] = $row;
        $total += $row['sum'];
    }
}

// =======================================
// 🔸 คำนวณส่วนลดโปรโมชั่น
// =======================================
$now = date('H:i:s');
$discount_total = 0;
$sqlPromo = "SELECT * FROM promotion WHERE active = 1";
$promos = $conn->query($sqlPromo);

while ($promo = $promos->fetch_assoc()) {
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
            if ($promo['promo_type'] == 'time') {
                if ($now < $promo['start_time'] || $now > $promo['end_time']) continue;
            }
            $discount_total += $promo['discount_amount'];
        }
    } elseif (!empty($promo['product_id'])) {
        foreach ($cart_items as $item) {
            if ($item['product_id'] == $promo['product_id'] && $item['qty'] >= $promo['required_qty']) {
                if ($promo['promo_type'] == 'time') {
                    if ($now < $promo['start_time'] || $now > $promo['end_time']) continue;
                }
                $discount_total += $promo['discount_amount'];
            }
        }
    }
}

$grand_total = $total - $discount_total;

$error_stock = ""; // ตัวแปรไว้ส่งข้อความ popup

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_date = date("Y-m-d H:i:s");
    $order_status = 1; 
    $cart = $_SESSION['cart'];

    // 🔸 ตรวจสอบ stock ก่อน
    $out_of_stock = [];
    foreach ($cart as $id => $qty) {
        $sql = "SELECT product_name, product_stock FROM product WHERE product_id = $id";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();

        if ($row['product_stock'] < $qty) {
            $out_of_stock[] = [
                'name' => $row['product_name'],
                'stock' => $row['product_stock'],
                'want' => $qty
            ];
        }
    }

    // 🔸 ถ้ามีสินค้าสต๊อกไม่พอ
    if (!empty($out_of_stock)) {
        $error_stock = "<ul style='text-align:left;'>";
        foreach ($out_of_stock as $p) {
            $error_stock .= "<li>🧁 {$p['name']} (มี {$p['stock']} ชิ้น แต่สั่ง {$p['want']} ชิ้น)</li>";
        }
        $error_stock .= "</ul>";
    } 
    else {
        // 🔸 ถ้า stock พอ → ดำเนินการต่อ
        $sql = "INSERT INTO TBL_order (order_date, order_amount, order_status_ID, customer_ID)
                VALUES ('$order_date', '$grand_total', '$order_status', '$customer_id')";

        if (mysqli_query($conn, $sql)) {
            $order_id = mysqli_insert_id($conn);

            foreach ($cart as $id => $qty) {
                $sql = "SELECT product_price FROM product WHERE product_id = $id";
                $result = $conn->query($sql);
                $row = $result->fetch_assoc();
                $price = $row['product_price'];

                $conn->query("INSERT INTO order_detail (order_id, product_id, qty, price) 
                              VALUES ('$order_id', '$id', '$qty', '$price')");
            }

            // 🔸 ลด stock
            $sql_update_stock = "UPDATE product p
                                JOIN order_detail od ON p.product_id = od.product_id
                                SET p.product_stock = p.product_stock - od.qty
                                WHERE od.order_id = $order_id";
            $conn->query($sql_update_stock);
            
            unset($_SESSION['cart']);
            $_SESSION['message'] = "สั่งซื้อเรียบร้อยแล้ว! เลขที่สั่งซื้อ #$order_id";
            header("Location: thankyou.php?id=$order_id&total=$grand_total&discount=$discount_total");
            exit;
        } else {
            $error_stock = "เกิดข้อผิดพลาดในการบันทึกคำสั่งซื้อ: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>Checkout | Bakery Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="index.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
  <!-- ✅ SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gradient-to-br from-yellow-100 via-orange-50 to-amber-100 min-h-screen flex items-center justify-center p-10 font-sans">

  <div class="w-full max-w-7xl bg-white shadow-2xl rounded-3xl p-12 border border-orange-200">
    <h2 class="text-4xl font-extrabold text-orange-700 mb-10 text-center flex items-center justify-center gap-3">
      🥖 <span>Checkout – ยืนยันการสั่งซื้อ</span>
    </h2>

    <?php
    $q_customer = mysqli_query($conn,"SELECT * FROM customer WHERE customer_id = '$customer_id'");
    $customer = mysqli_fetch_assoc($q_customer);
    ?>

    <div class="bg-orange-50 p-6 rounded-2xl mb-8 border border-orange-200 shadow-sm text-lg">
      <h4 class="text-xl font-semibold text-orange-800 mb-4">
        <i class="fa-solid fa-user"></i> ข้อมูลผู้รับสินค้า
      </h4>
      <p class="text-gray-700 mb-1"><span class="font-medium">ชื่อผู้รับ:</span> <?= $customer['customer_name']." ".$customer['customer_sname'] ?></p>
      <p class="text-gray-700 mb-1"><span class="font-medium">ที่อยู่:</span> <?= $customer['customer_address'] ?></p>
      <p class="text-gray-700"><span class="font-medium">เบอร์โทร:</span> <?= $customer['customer_phone'] ?></p>
    </div>

    <form method="post">
      <div class="overflow-x-auto rounded-2xl border border-orange-200 shadow-lg">
        <table class="min-w-full text-lg">
          <thead class="bg-orange-400 text-white">
            <tr>
              <th class="py-4 px-6 text-left">สินค้า</th>
              <th class="py-4 px-6 text-center">จำนวน</th>
              <th class="py-4 px-6 text-center">ราคา/ชิ้น</th>
              <th class="py-4 px-6 text-right">รวม</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-orange-100 bg-white">
            <?php foreach ($cart_items as $item): ?>
            <tr class="hover:bg-orange-50">
              <td class="py-4 px-6 text-gray-700"><?= htmlspecialchars($item['product_name']) ?></td>
              <td class="py-4 px-6 text-center text-gray-800"><?= $item['qty'] ?></td>
              <td class="py-4 px-6 text-center text-gray-800"><?= number_format($item['product_price']) ?> บาท</td>
              <td class="py-4 px-6 text-right font-semibold text-orange-700"><?= number_format($item['sum']) ?> บาท</td>
            </tr>
            <?php endforeach; ?>
            <tr class="bg-green-50 font-semibold text-green-700">
              <td colspan="3" class="py-4 px-6 text-right">ส่วนลดโปรโมชั่น</td>
              <td class="py-4 px-6 text-right">-<?= number_format($discount_total, 2) ?> บาท</td>
            </tr>
            <tr class="bg-orange-50 font-bold">
              <td colspan="3" class="py-4 px-6 text-right">รวมทั้งหมด</td>
              <td class="py-4 px-6 text-right text-orange-600"><?= number_format($grand_total) ?> บาท</td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="mt-10 flex justify-between text-lg">
        <a href="basket.php" 
           class="px-6 py-3 bg-orange-200 hover:bg-orange-300 text-orange-800 rounded-xl shadow transition">
          <i class="fa-solid fa-arrow-left"></i> กลับตะกร้า
        </a>
        <button type="submit" 
                class="px-8 py-3 bg-orange-500 hover:bg-orange-600 text-white rounded-xl shadow-lg transition">
          <i class="fa-solid fa-credit-card"></i> ยืนยันสั่งซื้อ
        </button>
      </div>
    </form>
  </div>

  <!-- ✅ SweetAlert2 popup -->
  <?php if (!empty($error_stock)) : ?>
  <script>
  Swal.fire({
    icon: 'error',
    title: 'ไม่สามารถทำรายการได้ 😢',
    html: `<?= $error_stock ?>`,
    confirmButtonText: 'ตกลง',
    confirmButtonColor: '#f97316'
  })
  </script>
  <?php endif; ?>

</body>
</html>
