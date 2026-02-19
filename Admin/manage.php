<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}
// 🔹 เชื่อมต่อฐานข้อมูล
$hostname = "localhost";
$database = "u299560388_2568gp32";
$username = "u299560388_2568gp32";
$password = "Gp32@2518";

$mysqli = new mysqli($hostname, $username, $password, $database);
if ($mysqli->connect_error) die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $mysqli->connect_error);
$mysqli->set_charset("utf8");

// 🔹 เปลี่ยนสถานะ (AJAX)
if (isset($_POST['order_id']) && isset($_POST['status_id'])) {
    $order_id = intval($_POST['order_id']);
    $status_id = intval($_POST['status_id']);
    $sql_update = "UPDATE TBL_order SET order_status_ID = $status_id WHERE order_ID = $order_id";
    if ($mysqli->query($sql_update)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => $mysqli->error]);
    }
    exit;
}

// 🔹 Pagination
$limit = 20; // จำนวนรายการต่อหน้า
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 🔹 นับจำนวนทั้งหมด
$totalResult = $mysqli->query("SELECT COUNT(*) AS total FROM TBL_order");
$totalRows = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// 🔹 ดึงข้อมูลคำสั่งซื้อ (เรียงจากน้อยไปมาก)
$sql = "
SELECT 
    o.order_ID,
    o.customer_ID,
    o.order_date,
    o.order_amount,
    o.order_status_ID,
    s.order_status_name,
    c.customer_id,
    c.customer_name,
    c.customer_sname,
    c.customer_email
FROM TBL_order o
LEFT JOIN status s ON o.order_status_ID = s.order_status_ID
LEFT JOIN customer c ON o.customer_ID = c.customer_id
ORDER BY o.order_ID DESC
LIMIT $limit OFFSET $offset
";

$result = $mysqli->query($sql);
if(!$result) die('❌ SQL Error: ' . $mysqli->error);

// 🔹 ดึงสถานะทั้งหมด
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
    <link rel="stylesheet" href="index.css">  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">

  <style>
    body {
      background-color: #FFF2CC;
    }
    .fade { transition: background-color 0.6s; }

    /* ✅ ปุ่มสถานะ */
    .status-btn {
      display: inline-block;
      padding: 6px 14px;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 9999px;
      cursor: pointer;
      transition: 0.2s;
      min-width: 130px;
      text-align: center;
    }
    .status-btn:hover {
      filter: brightness(1.05);
      transform: scale(1.05);
    }

    /* ✅ ปุ่มใน popup */
    .status-option {
      width: 100%;
      padding: 8px 0;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 10px;
      transition: 0.2s;
      font-family: 'Prompt', sans-serif;
    }
    .status-option:hover {
      transform: scale(1.05);
      opacity: 0.9;
    }

    /* ✅ ฟอนต์ในตาราง */
    table th, table td {
      font-family: 'Prompt', sans-serif;
      font-size: 1.05rem;
    }

    /* ✅ Pagination */
    .pagination a, .pagination span {
      display: inline-block;
      min-width: 40px;
      height: 40px;
      line-height: 38px;
      text-align: center;
      border-radius: 8px;
      border: 1px solid #ddd;
      margin: 0 4px;
      font-weight: 500;
      font-family: 'Prompt', sans-serif;
      transition: all 0.2s;
      color: #3b2f2f;
      background-color: white;
    }
    .pagination a:hover {
      background-color: #f5f5f5;
      box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    .pagination .active {
      background-color: #d1d5db; /* สีเทา */
      color: black;
      border-color: #bbb;
    }
    .pagination .disabled {
      opacity: 0.4;
      cursor: not-allowed;
    }
  </style>
</head>
<body class="min-h-screen">
  <?php include "menu.php"; ?>
<div class = "flex flex-col">
    <main class="flex-grow bg-[#FFFFFF]/60 py-10">
    <div class="container mx-auto px-6">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">ประวัติการคำสั่งซื้อทั้งหมด</h1>
      <h2 class="text-2xl font-semibold text-[#FFAE00] mb-2">จัดการคำสั่งซื้อ</h2>
      <div class="h-[2px] bg-[#947455] w-100 mb-8"></div>

      <div class="overflow-x-auto bg-white rounded-lg shadow-md border border-[#975F44]/40">
        <table class="min-w-full border-collapse text-center">
          <thead class="bg-[#3c2e1c] text-white">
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
            <?php if ($result->num_rows > 0): ?>
              <?php while($row = $result->fetch_assoc()): 
                $statusName = $statuses[$row['order_status_ID']];
                $bg = '#FFAE00'; $color = 'white';
                if ($statusName == 'จัดส่งสำเร็จ') { $bg = '#22c55e'; $color = 'white'; }
                elseif ($statusName == 'กำลังจัดส่ง') { $bg = '#eab308'; $color = 'white'; }
                elseif ($statusName == 'ยกเลิกคำสั่งซื้อ') { $bg = '#ef4444'; $color = 'white'; }
              ?>
                <tr id="row<?= $row['order_ID'] ?>" class="fade odd:bg-white even:bg-[#975F44]/10 hover:bg-[#FFF2CC]/40 transition">
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_ID'] ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['customer_name']) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['customer_sname']) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= htmlspecialchars($row['customer_email']) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= number_format($row['order_amount'],2) ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40"><?= $row['order_date'] ?></td>
                  <td class="py-2 px-4 border border-[#975F44]/40">
                    <span class="status-btn"
                          style="background-color: <?= $bg ?>; color: <?= $color ?>;"
                          data-id="<?= $row['order_ID'] ?>"
                          data-status="<?= $row['order_status_ID'] ?>">
                      <?= htmlspecialchars($statusName) ?>
                    </span>
                  </td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr><td colspan="7" class="py-4 text-gray-500">ไม่มีข้อมูลคำสั่งซื้อ</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- ✅ Pagination -->
      <div class="flex justify-center items-center mt-8 pagination">
        <?php if ($page > 1): ?>
          <a href="?page=1">First</a>
          <a href="?page=<?= $page - 1 ?>">&lt;</a>
        <?php else: ?>
          <span class="disabled">First</span>
          <span class="disabled">&lt;</span>
        <?php endif; ?>

        <?php
          $start = max(1, $page - 2);
          $end = min($totalPages, $page + 2);
          for ($i = $start; $i <= $end; $i++):
              $class = ($i == $page) ? 'active' : '';
        ?>
            <a href="?page=<?= $i ?>" class="<?= $class ?>"><?= $i ?></a>
        <?php endfor; ?>

        <?php if ($page < $totalPages): ?>
          <a href="?page=<?= $page + 1 ?>">&gt;</a>
          <a href="?page=<?= $totalPages ?>">Last</a>
        <?php else: ?>
          <span class="disabled">&gt;</span>
          <span class="disabled">Last</span>
        <?php endif; ?>
      </div>
    </div>
  </main>

  <!-- ✅ Popup เลือกสถานะ -->
  <div id="statusModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg shadow-lg p-6 w-80 font-prompt">
      <h2 class="text-lg font-bold mb-4 text-center">เลือกสถานะใหม่</h2>
      <div id="statusOptions" class="flex flex-col gap-3">
        <?php foreach($statuses as $id => $name): 
          $bg = '#FFAE00'; $color = 'white';
          if ($name == 'จัดส่งสำเร็จ') { $bg = '#22c55e'; $color = 'white'; }
          elseif ($name == 'กำลังจัดส่ง') { $bg = '#eab308'; $color = 'white'; }
          elseif ($name == 'ยกเลิกคำสั่งซื้อ') { $bg = '#ef4444'; $color = 'white'; }
        ?>
          <button class="status-option"
                  style="background-color: <?= $bg ?>; color: <?= $color ?>;"
                  data-status="<?= $id ?>">
            <?= htmlspecialchars($name) ?>
          </button>
        <?php endforeach; ?>
      </div>
      <button id="closeModal" class="mt-4 w-full bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded font-medium">ยกเลิก</button>
    </div>
  </div>
</div>  
    



  <script>
    const statuses = <?= json_encode($statuses) ?>;
    let currentOrderId = null;
    let currentBtn = null;

    function getStatusStyle(name) {
      if (name === 'จัดส่งสำเร็จ') return { bg: '#22c55e', color: 'white' };
      if (name === 'กำลังจัดส่ง') return { bg: '#eab308', color: 'white' };
      if (name === 'ยกเลิกคำสั่งซื้อ') return { bg: '#ef4444', color: 'white' };
      return { bg: '#FFAE00', color: 'white' };
    }

    $(".status-btn").click(function(){
      currentBtn = $(this);
      currentOrderId = $(this).data("id");
      $("#statusModal").fadeIn(200).css("display", "flex");
    });

    $("#closeModal").click(function(){
      $("#statusModal").fadeOut(200);
    });

    $(".status-option").click(function(){
      const newStatus = $(this).data("status");

      $.post("", { order_id: currentOrderId, status_id: newStatus }, function(res){
        try {
          const data = JSON.parse(res);
          if (data.status === "success") {
            const name = statuses[newStatus];
            const { bg, color } = getStatusStyle(name);
            currentBtn.text(name);
            currentBtn.data("status", newStatus);
            currentBtn.css({ backgroundColor: bg, color: color });
            $("#statusModal").fadeOut(200);
          } else {
            alert("❌ ไม่สามารถอัปเดตสถานะได้: " + data.message);
          }
        } catch(e) {
          alert("❌ การเชื่อมต่อผิดพลาด");
        }
      });
    });
  </script>
</body>
</html>
