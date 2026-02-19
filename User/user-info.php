<?php
session_start();
include 'config.php';
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$customer_id = $_SESSION['customer_id'];

// อัพเดทข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !isset($_POST['logout'])) {
    $name    = $_POST['customer_name'];
    $sname   = $_POST['customer_sname'];
    $email   = $_POST['customer_email'];
    $phone   = $_POST['customer_phone'];
    $address = $_POST['customer_address'];

    $image_sql = "";
    if (!empty($_FILES['customer_image']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
        $image_name = time() . "_" . basename($_FILES["customer_image"]["name"]);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES["customer_image"]["tmp_name"], $target_file)) {
            $image_sql = ", customer_image='$image_name'";
        }
    }

    $sql = "UPDATE customer 
            SET customer_name='$name',
                customer_sname='$sname',
                customer_email='$email',
                customer_phone='$phone',
                customer_address='$address'
                $image_sql
            WHERE customer_id=$customer_id";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('อัพเดทข้อมูลเรียบร้อย'); window.location='user-info.php';</script>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$sql = "SELECT * FROM customer WHERE customer_id=$customer_id";
$result = $conn->query($sql);
$customer = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>โปรไฟล์ผู้ใช้</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" type="image/png" href="../Picture/logo-title.png">
  <link rel="stylesheet" href="index.css"> 
</head>
<body class="bg-[#f7f3e9] font-sans flex items-center justify-center min-h-screen">
  
  <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden">
    
    <!-- ปุ่มย้อนกลับ -->
    <div class="px-6 py-4 bg-[#f1e3d3]">
      <a href="index.php" class="text-[#5c3a21] font-medium hover:underline">&larr; ย้อนกลับ</a>
    </div>

    <!-- Header -->
    <div class="bg-[#5c3a21] text-white flex items-center justify-between px-8 py-6">
      <div class="flex items-center space-x-5">
            <?php if (!empty($customer['customer_image'])): ?>
                <img src="uploads/<?= $customer['customer_image'] ?>" alt="User Image" class=" mb-2 w-36 h-36 object-cover rounded-full">
            <?php else: ?>
                <img src="<?php echo $base_url; ?>Test/assets/images/no_images.jpg" alt="No Image" class="rounded-full mb-2 w-36 h-36">
            <?php endif; ?>
        <div>
          <h2 class="font-bold text-2xl"><?= $customer['customer_name'] ?></h2>
          <p class="text-sm text-[#f1e3d3]"><?= $customer['customer_email'] ?></p>
        </div>
      </div>
      <div class="flex items-center space-x-4">
        <a href="user-history.php" class="text-sm underline hover:text-yellow-200">ดูประวัติการสั่งซื้อ</a>
        <!-- ปุ่มออกจากระบบ -->
         <form method="post" class="">
            <button type="submit" name="logout" class="bg-red-400 hover:bg-red-500 text-white px-5 py-2 rounded-lg shadow-md transition">
                ออกจากระบบ
            </button>
        </form>
      </div>
    </div>

    <!-- Content -->
    <div class="p-10 space-y-6">
      <form method="post" enctype="multipart/form-data"class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <label class="block text-gray-700 mb-1">ชื่อ</label>
            <input type="text" name="customer_name" value="<?= $customer['customer_name'] ?>" required class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-[#a47148]">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">นามสกุล</label>
            <input type="text" name="customer_sname" value="<?= $customer['customer_sname'] ?>" required class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-[#a47148]">
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <label class="block text-gray-700 mb-1">Email</label>
            <input type="email" name="customer_email" value="<?= $customer['customer_email'] ?>" required class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-[#a47148]">
          </div>
          <div>
            <label class="block text-gray-700 mb-1">เบอร์โทร</label>
            <input type="tel" name="customer_phone" value="<?= $customer['customer_phone'] ?>" required class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-[#a47148]">
          </div>
        </div>

        <div>
          <label class="block text-gray-700 mb-1">ที่อยู่</label>
          <textarea name="customer_address" required class="w-full border border-gray-300 rounded-lg px-4 py-3 text-lg focus:outline-none focus:ring-2 focus:ring-[#a47148]" ><?= $customer['customer_address'] ?></textarea>
        </div>

        <div>
          <label class="block text-gray-700 mb-1">เปลี่ยนรูปโปรไฟล์</label>
          <input type="file" name="customer_image" class="block w-full text-sm text-gray-600 border border-gray-300 rounded-lg
            file:mr-4 file:py-3 file:px-6 file:rounded-lg file:border-0 
            file:text-sm file:font-semibold 
            file:bg-[#d7b899] file:text-[#5c3a21] 
            hover:file:bg-[#cfa57e] cursor-pointer">
        </div>

        <div class="flex justify-center">
          <!-- ปุ่มบันทึกสีเขียว -->
          <button type="submit" 
            class="                /* สีพื้นหลัง: เขียวมรกต (Emerald Green) */
                bg-green-500 hover:bg-green-600 text-white text-xl font-semibold px-10 py-4 rounded-xl shadow-lg transition 
                
                /* สไตล์ปุ่ม */
                text-white 
                font-bold 
                rounded-xl /* โค้งมนสวยงาม */
                px-5 py-2.5 /* ขนาดกำลังดี ไม่ใหญ่เกินไป */
                mt-3 
                
                /* เอฟเฟกต์ */
                transition-all duration-200 ease-in-out 
                shadow-lg hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#009688]/50
            ">
            บันทึกการเปลี่ยนแปลง
          </button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
