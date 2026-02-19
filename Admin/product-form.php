<?php
session_start();
include 'config.php';

$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

// รับค่าจากฟอร์ม
$product_id   = trim($_POST['product_id']);
$product_name = trim($_POST['product_name']);
$price        = trim($_POST['product_price']);
$detail       = trim($_POST['product_detail']);
$stock        = trim($_POST['product_stock']);
$category     = trim($_POST['category_id']);

$folder = '../uploadimg/';
$image_name = $_FILES['product_image']['name'];
$image_tmp  = $_FILES['product_image']['tmp_name'];

// ตรวจสอบว่าเป็นสินค้าใหม่หรือสินค้าเก่า
$check = $conn->query("SELECT * FROM product WHERE product_id = '$product_id'");
$is_update = $check && $check->num_rows > 0;

// ถ้ามีรูปใหม่ → ย้ายไฟล์
if (!empty($image_name)) {
    $target_file = $folder . basename($image_name);
    move_uploaded_file($image_tmp, $target_file);

    // ถ้าเป็นการแก้ไข → ลบรูปเก่าออก
    if ($is_update) {
        $old = $check->fetch_assoc();
        if (!empty($old['product_image']) && file_exists($folder . $old['product_image'])) {
            unlink($folder . $old['product_image']);
        }
    }
} else {
    // ถ้าไม่มีอัปโหลดรูปใหม่ และเป็นการแก้ไข → ใช้รูปเก่าแทน
    if ($is_update) {
        $old = $check->fetch_assoc();
        $image_name = $old['product_image'];
    }
}

// ถ้าเป็นสินค้าใหม่ → INSERT
if (!$is_update) {
    $sql = "INSERT INTO product (product_id,product_name, product_price, product_detail, product_stock, product_image, category_id) 
            VALUES ('$product_id','$product_name','$price','$detail','$stock','$image_name','$category')";
} else {
    // ถ้าเป็นการแก้ไข → UPDATE
    $sql = "UPDATE product 
            SET product_name='$product_name',
                product_price='$price',
                product_detail='$detail',
                product_stock='$stock',
                product_image='$image_name',
                category_id='$category'
            WHERE product_id='$product_id'";
}

// รันคำสั่ง
if ($conn->query($sql)) {
    $_SESSION['message'] = 'บันทึกข้อมูลสำเร็จ';
} else {
    $_SESSION['message'] = 'เกิดข้อผิดพลาด: ' . $conn->error;
}

mysqli_close($conn);
header('Location: ' . $base_url . 'Admin/insert_product.php');
exit;
?>
