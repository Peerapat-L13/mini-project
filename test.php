<?php
// 🔹 เชื่อมต่อฐานข้อมูล
$hostname = "localhost";
$database = "u299560388_2568gp32";
$username = "u299560388_2568gp32";
$password = "Gp32@2518";

$mysqli = new mysqli($hostname, $username, $password, $database);

// ตรวจสอบการเชื่อมต่อ
if ($mysqli->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $mysqli->connect_error);
}

// ตั้งค่าภาษาให้รองรับภาษาไทย
$mysqli->set_charset("utf8");

// 🔹 ดึงข้อมูลคำสั่งซื้อจากฐานข้อมูล
$sql = "
SELECT 
    o.order_ID AS order_id,
    c.customer_name AS name,
    c.customer_sname AS surname,
    COUNT(od.product_id) AS item_count,
    c.customer_email AS email,
    DATE_FORMAT(o.order_date, '%d/%m/%Y') AS order_date
FROM TBL_order o
JOIN customer c ON o.customer_ID = c.customer_ID
JOIN order_detail od ON o.order_ID = od.order_ID
GROUP BY o.order_ID, c.customer_name, c.customer_sname, c.customer_email, o.order_date
ORDER BY o.order_ID DESC
";

$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จัดการคำสั่งซื้อ | Sugar Cloud Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background-color: #FFF2CC; /* พื้นหลังหลังสุด */
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-white shadow-md py-4">
    <div class="container mx-auto flex justify-between items-center px-4">
      <div class="flex items-center space-x-3">
        <img src="logo.png" alt="logo" class="h-10">
        <h1 class="text-2xl font-bold text-[#947455]">Sugar Cloud Admin</h1>
      </div>
      <ul class="flex space-x-6 text-[#947455] font-medium">
        <li><a href="admin_order.php" class="hover:underline">จัดการคำสั่งซื้อ</a></li>
        <li><a href="logout.php" class="hover:underline">ออกจากระบบ</a></li>
      </ul>
    </div>
  </nav>

  <!-- Content -->
  <main class="flex-grow bg-[#FFFFFF]/60 py-10">
    <div class="container mx-auto px-6">
      <h2 class="text-2xl font-bold text-gray-800 mb-2">จัดการคำสั่งซื้อ</h2>
      <div class="h-[2px] bg-[#947455] w-40 mb-8"></div>

      <div class="overflow-x-auto bg-white rounded-lg shadow-md border border-[#975F44]/40">
        <table class="min-w-full border-collapse text-sm text-center">
          <thead class="bg-[#975F44] text-white">
            <tr>
              <th class="py-3 px-4 border border-[#975F44]">รหัสคำสั่งซื้อ</th>
              <th class="py-3 px-4 border border-[#975F44]">ชื่อ</th>
              <th class="py-3 px-4 border border-[#975F44]">นามสกุล</th>
              <th class="py-3 px-4 border border-[#975F44]">จำนวนรายการที่สั่ง</th>
              <th class="py-3 px-4 border border-[#975F44]">Email</th>
              <th class="py-3 px-4 border border-[#975F44]">วันที่สั่งซื้อ</th>
            </tr>
          </thead>
          <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr class="odd:bg-white even:bg-[#975F44]/10 hover:bg-[#FFF2CC]/40 transition">
                <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_id'] ?></td>
                <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['name']) ?></td>
                <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['surname']) ?></td>
                <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['item_count'] ?></td>
                <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['email']) ?></td>
                <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_date'] ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <footer class="bg-white text-center text-sm text-[#947455] py-4 border-t">
    © <?= date('Y'); ?> Sugar Cloud Bakery — Admin Dashboard
  </footer>

</body>
</html>