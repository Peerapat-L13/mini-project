<?php
session_start();
include 'config.php';

// รับค่าจากฟอร์ม login.php
$email = trim($_POST['email']);
$password = trim($_POST['password']);

// ตรวจสอบว่า กรอกข้อมูลครบหรือไม่
if (empty($email) || empty($password)) {
    echo "<script>alert('กรุณากรอกอีเมลและรหัสผ่าน'); window.location='login.php';</script>";
    exit();
}

// ค้นหาผู้ใช้ในฐานข้อมูล
$sql = "SELECT * FROM customer WHERE customer_email='$email' AND customer_password='$password' LIMIT 1";
$result = mysqli_query($conn, $sql);

// ถ้าพบข้อมูล
if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    // เก็บข้อมูลลง session
    $_SESSION['customer_id']   = $row['customer_id'];
    $_SESSION['customer_name'] = $row['customer_name'];
    $_SESSION['customer_email'] = $row['customer_email'];

    // redirect ไปหน้าแรก (หรือ dashboard)
    echo "<script>alert('เข้าสู่ระบบสำเร็จ!'); window.location='index.php';</script>";
    exit();
} else {
    echo "<script>alert('อีเมลหรือรหัสผ่านไม่ถูกต้อง'); window.location='login.php';</script>";
    exit();
}
?>
