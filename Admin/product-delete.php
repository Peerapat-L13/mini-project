<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}
// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(!empty($_GET['id'])) {
    $product_id = (int) $_GET['id'];

    // ดึงข้อมูลสินค้ามาเพื่อเช็ครูป
    $sql_select = "SELECT product_image FROM product WHERE product_id = '$product_id'";
    $result = $conn->query($sql_select);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $image = $row['product_image'];

        // ลบข้อมูลในตาราง
        $sql_delete = "DELETE FROM product WHERE product_id = '$product_id'";
        if($conn->query($sql_delete)){
            // ลบไฟล์รูปออกจากโฟลเดอร์ ถ้ามี
            if(!empty($image) && file_exists("upload_image/".$image)){
                @unlink("upload_image/".$image);
            }
            $_SESSION['message'] = "ลบข้อมูลสินค้าสำเร็จ";
        } else {
            $_SESSION['message'] = "เกิดข้อผิดพลาดในการลบสินค้า: " . $conn->error;
        }
    } else {
        $_SESSION['message'] = "ไม่พบสินค้าที่ต้องการลบ";
    }
} else {
    $_SESSION['message'] = "ไม่ได้ระบุสินค้า";
}

$conn->close();
header("Location: ".$base_url.'Admin/insert_product.php');
exit;
?>
