<?php
// 🔹 เชื่อมต่อฐานข้อมูล
$hostname = "localhost";
$database = "u299560388_2568gp32";
$username = "u299560388_2568gp32";
$password = "Gp32@2518";

$mysqli = new mysqli($hostname, $username, $password, $database);
if ($mysqli->connect_error) die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $mysqli->connect_error);
$mysqli->set_charset("utf8");

// 🔹 ถ้ามีการส่งค่าแก้ไขสถานะเข้ามา (AJAX)
if (isset($_POST['order_id']) && isset($_POST['status_id'])) {
    $order_id = intval($_POST['order_id']);
    $status_id = intval($_POST['status_id']);
    $mysqli->query("UPDATE TBL_order SET order_status_ID=$status_id WHERE order_ID=$order_id");
    echo "success";
    exit;
}

// 🔹 ดึงข้อมูลคำสั่งซื้อทั้งหมด พร้อมข้อมูลลูกค้า
$sql = "
SELECT 
    o.order_ID,
    o.customer_ID,
    o.order_date,
    o.order_amount,
    s.order_status_name,
    c.customer_id,
    c.customer_name,
    c.customer_sname,
    c.customer_email
FROM TBL_order o
LEFT JOIN status s ON o.order_status_ID = s.order_status_ID
LEFT JOIN customer c ON o.customer_ID = c.customer_id
ORDER BY o.order_date DESC
";

$result = $mysqli->query($sql);

if(!$result) {
    die('❌ SQL Error: ' . $mysqli->error);
}

// 🔹 ดึงข้อมูลสถานะทั้งหมด (ไว้ใช้ใน <select>)
$statusResult = $mysqli->query("SELECT * FROM status");
$statuses = [];
while ($s = $statusResult->fetch_assoc()) {
    $statuses[$s['order_status_ID']] = $s['order_status_name'];
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จัดการคำสั่งซื้อ | Sugar Cloud Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    body { background-color: #FFF2CC; }
    select {
      border: 1px solid #975F44;
      border-radius: 6px;
      padding: 4px;
    }
  </style>
</head>
<body class="min-h-screen flex flex-col">

  <?php include "include/menu.php"; ?>

  <main class="flex-grow bg-[#FFFFFF]/60 py-10">
    <div class="container mx-auto px-6">
      <h2 class="text-2xl font-bold text-gray-800 mb-2">ประวัติการคำสั่งซื้อทั้งหมด</h2>
      <h3 class="text-2xl font-bold text-[#FFAE00] mb-2">จัดการคำสั่งซื้อ</h3>
      <div class="h-[2px] bg-[#947455] w-100 mb-8"></div>

      <div class="overflow-x-auto bg-white rounded-lg shadow-md border border-[#975F44]/40">
        <table class="min-w-full border-collapse text-sm text-center">
          <thead class="bg-[#975F44] text-white">
            <tr>
              <th class="py-3 px-4 border border-[#975F44]">รหัสคำสั่งซื้อ</th>
              <th class="py-3 px-4 border border-[#975F44]">ชื่อ</th>
              <th class="py-3 px-4 border border-[#975F44]">นามสกุล</th>
              <th class="py-3 px-4 border border-[#975F44]">Email</th>
              <th class="py-3 px-4 border border-[#975F44]">ราคาที่สั่ง</th>
              <th class="py-3 px-4 border border-[#975F44]">วันที่สั่งซื้อ</th>
              <th class="py-3 px-4 border border-[#975F44]">สถานะคำสั่งซื้อ</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result && $result->num_rows > 0): ?>
              <?php while($row = $result->fetch_assoc()): ?>
                <tr class="odd:bg-white even:bg-[#975F44]/10 hover:bg-[#FFF2CC]/40 transition">
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_ID'] ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['customer_name']) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['customer_sname']) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['customer_email']) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_amount'] ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_date'] ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40">
                    <select class="status-select" data-id="<?= $row['order_ID'] ?>">
                      <?php foreach($statuses as $id => $name): ?>
                        <option value="<?= $id ?>" <?= ($name == $row['order_status_name']) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($name) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="py-4 text-gray-500">ไม่มีข้อมูลคำสั่งซื้อ</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <script>
    // 🔹 อัปเดตสถานะด้วย AJAX
    $(".status-select").change(function(){
      const order_id = $(this).data("id");
      const status_id = $(this).val();
      $.post("", { order_id, status_id }, function(res){
        if(res === "success"){
          alert("✅ อัปเดตสถานะสำเร็จแล้ว!");
          location.reload();
        } else {
          alert("❌ เกิดข้อผิดพลาดในการอัปเดต");
        }
      });
    });
  </script>
</body>
</html>
