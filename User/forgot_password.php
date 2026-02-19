<?php
session_start();
include 'config.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';
use PHPMailer\PHPMailer\PHPMailer;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    // 🔹 ตรวจสอบว่าอีเมลนี้อยู่ในระบบไหม
    $sql = "SELECT * FROM customer WHERE customer_email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $user_name = $user['customer_name']; // ✅ ดึงชื่อจากผลลัพธ์โดยตรง

        // ✅ สร้างรหัส OTP
        $otp = rand(100000, 999999);
        $_SESSION['otp'] = $otp;
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp_time'] = time();

        // ✅ ส่งอีเมลด้วย PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'peerapatggez@gmail.com'; // 🔸อีเมลของคุณ
            $mail->Password = 'bqcy tnfv hglw cdgc';    // 🔸App Password จาก Gmail
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('peerapatggez@gmail.com', 'Sugar Cloud');
            $mail->addAddress($email);

            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';
            $mail->isHTML(true);
            $mail->Subject = 'รหัส OTP สำหรับรีเซ็ตรหัสผ่านของคุณ';
            $mail->Body = "
                <div style='font-family: Prompt, sans-serif; font-size:16px;'>
                    สวัสดีคุณ <b>{$user_name}</b><br><br>
                    รหัส OTP ของคุณคือ: 
                    <h2 style='color:#DE5323;'>{$otp}</h2>
                    รหัสนี้จะหมดอายุใน <b>5 นาที</b><br><br>
                    ขอบคุณที่ใช้บริการ <b>Sugar Cloud</b> 🍪☁️
                </div>
            ";

            $mail->send();

            echo "<script>alert('ส่งรหัส OTP ไปที่อีเมลของคุณแล้ว'); window.location='verify_otp.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('ไม่สามารถส่งอีเมลได้: {$mail->ErrorInfo}');</script>";
        }

    } else {
        $error = "❌ ไม่พบอีเมลนี้ในระบบ";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ลืมรหัสผ่าน | Sugar Cloud</title>
<link rel="stylesheet" href="index.css"> 
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdf8e8]">
<div class="w-full max-w-md p-8 bg-white shadow-xl rounded-lg">
    <h2 class="text-2xl font-bold text-center mb-6">ลืมรหัสผ่าน</h2>
    <?php if (!empty($error)) echo "<p class='text-red-500 text-center mb-4'>$error</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="กรอกอีเมลของคุณ" required
               class="w-full px-4 py-3 border border-gray-300 rounded-md mb-4">
        <button type="submit"
                class="w-full bg-[#DE5323] text-white py-2 rounded-md font-semibold hover:bg-[#C54820]">
            ส่ง OTP
        </button>
    </form>
</div>
</body>
</html>
