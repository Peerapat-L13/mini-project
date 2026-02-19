<?php
// แสดง error ทั้งหมด (ช่วยดีบัก)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 🔹 เชื่อมต่อฐานข้อมูล
$hostname = "localhost";
$database = "u299560388_2568gp32";
$username = "u299560388_2568gp32";
$password = "Gp32@2518";

$mysqli = new mysqli($hostname, $username, $password, $database);
if ($mysqli->connect_error) {
    die("❌ เชื่อมต่อฐานข้อมูลล้มเหลว: " . $mysqli->connect_error);
}

// 🔹 ตรวจสอบประเภทสินค้าที่เลือก
$type = isset($_GET['type']) ? $_GET['type'] : 'ทั้งหมด';

// 🔹 คำสั่ง SQL ตรวจสอบว่ามีตารางจริงไหม
$table_name = "products"; // ✅ แก้ตรงนี้ถ้าชื่อตารางไม่ใช่ products

if ($type == 'ทั้งหมด') {
    $query = "SELECT * FROM $table_name";
} else {
    $query = "SELECT * FROM $table_name WHERE category = '$type'";
}

$result = $mysqli->query($query);

// ✅ ตรวจสอบว่าคำสั่ง SQL สำเร็จไหม
if (!$result) {
    die("❌ คำสั่ง SQL ผิดพลาด: " . $mysqli->error);
}

// 🔹 สรุปข้อมูล
$total_income = 0;
$total_orders = 0;
$best_seller = null;
$best_sales = 0;

// ✅ ตรวจสอบว่ามีข้อมูลไหม
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $total_income += $row['income'];
        $total_orders += $row['orders'];
        if ($row['orders'] > $best_sales) {
            $best_sales = $row['orders'];
            $best_seller = $row;
        }
    }
    $result->data_seek(0);
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>สรุปยอดขายทั้งหมด | Sugar Cloud</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f3eadb] min-h-screen">
  <div class="max-w-6xl mx-auto py-10 px-5">
    <h1 class="text-2xl font-bold mb-6">สรุปยอดขายทั้งหมด</h1>

    <!-- 🔹 ComboBox -->
    <form method="GET" class="mb-6">
      <select name="type" onchange="this.form.submit()"
        class="border border-gray-400 rounded-md px-3 py-2 bg-white">
        <option value="ทั้งหมด" <?= $type == 'ทั้งหมด' ? 'selected' : '' ?>>ทั้งหมด</option>
        <option value="ขนมปัง" <?= $type == 'ขนมปัง' ? 'selected' : '' ?>>ขนมปัง</option>
        <option value="คุกกี้" <?= $type == 'คุกกี้' ? 'selected' : '' ?>>คุกกี้</option>
        <option value="โดนัท" <?= $type == 'โดนัท' ? 'selected' : '' ?>>โดนัท</option>
        <option value="เครื่องดื่ม" <?= $type == 'เครื่องดื่ม' ? 'selected' : '' ?>>เครื่องดื่ม</option>
      </select>
    </form>

    <!-- 🔹 สรุป 3 กล่อง -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
      <div class="bg-white rounded-xl p-5 shadow text-center">
        <p class="text-gray-500">รายได้ทั้งหมด</p>
        <p class="text-3xl font-bold text-yellow-600"><?= number_format($total_income, 0) ?> THB</p>
      </div>
      <div class="bg-white rounded-xl p-5 shadow text-center">
        <p class="text-gray-500">จำนวนออเดอร์ทั้งหมด</p>
        <p class="text-3xl font-bold text-green-600"><?= number_format($total_orders, 0) ?></p>
      </div>
      <div class="bg-white rounded-xl p-5 shadow text-center">
        <p class="text-gray-500">สินค้าขายดี</p>
        <?php if ($best_seller): ?>
          <p class="text-xl font-semibold"><?= htmlspecialchars($best_seller['name']) ?></p>

          <!-- ✅ บรรทัดรูปภาพ (ใส่เองได้ภายหลัง)
          <img src="<?= htmlspecialchars($best_seller['image']) ?>" alt="Best Seller" class="mx-auto w-20 h-20 object-cover mt-2 rounded-lg">
          -->
        <?php else: ?>
          <p class="text-gray-400">ไม่มีข้อมูล</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- 🔹 ตารางข้อมูล -->
    <div class="overflow-x-auto bg-white rounded-xl shadow">
      <table class="min-w-full text-left border-collapse">
        <thead class="bg-[#cba47a] text-white">
          <tr>
            <th class="px-4 py-2">ลำดับ</th>
            <th class="px-4 py-2">ยอดขาย</th>
            <th class="px-4 py-2">ชื่อสินค้า</th>
            <th class="px-4 py-2">ราคา</th>
            <th class="px-4 py-2">รายได้</th>
            <th class="px-4 py-2">ประเภท</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          if ($result->num_rows > 0) {
            $i = 1;
            while ($row = $result->fetch_assoc()): ?>
            <tr class="<?= $i % 2 == 0 ? 'bg-[#f8f4ef]' : 'bg-white' ?>">
              <td class="px-4 py-2"><?= $i++ ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['sales']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['name']) ?></td>
              <td class="px-4 py-2"><?= number_format($row['price'], 2) ?> ฿</td>
              <td class="px-4 py-2"><?= number_format($row['income'], 0) ?> ฿</td>
              <td class="px-4 py-2"><?= htmlspecialchars($row['category']) ?></td>
            </tr>
          <?php endwhile; 
          } else {
            echo '<tr><td colspan="6" class="text-center py-4 text-gray-500">ไม่มีข้อมูล</td></tr>';
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</body>
</html>
