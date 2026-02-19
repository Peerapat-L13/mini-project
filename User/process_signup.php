<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // รับค่าจากฟอร์ม (ใช้ชื่อเดียวกับ input name)
    $fname    = trim($_POST['first_name']);
    $lname    = trim($_POST['last_name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);
 
    // เช็กว่ากรอกครบไหม
    if (empty($fname) || empty($lname) || empty($email) || empty($password) || empty($phone) || empty($address)) {
        echo "<script>alert('กรุณากรอกข้อมูลให้ครบถ้วน'); window.location='register.php';</script>";
        exit;
    }

    // ✅ เช็กอีเมลซ้ำ
    $checkEmail = "SELECT * FROM customer WHERE customer_email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $checkEmail);

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<script>alert('อีเมลนี้ถูกใช้งานแล้ว กรุณาใช้อีเมลอื่น'); window.location='register.php';</script>";
        exit;
    }

    // ใช้ customer_sname (ตรงกับโครงสร้างตารางที่คุณมี)
    $sql = "INSERT INTO customer 
            (customer_name, customer_sname, customer_email, customer_password, customer_phone, customer_address) 
            VALUES ('$fname', '$lname', '$email', '$password', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ! กรุณาเข้าสู่ระบบ'); window.location='login.php';</script>";
        exit;
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด: " . mysqli_error($conn) . "'); window.location='register.php';</script>";
        exit;
    }
}
?>
