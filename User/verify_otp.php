<?php
session_start();
if (!isset($_SESSION['otp'])) {
    header("Location: forgot_password.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $otp_input = trim($_POST['otp']);
    $otp_session = $_SESSION['otp'];
    $otp_time = $_SESSION['otp_time'];

    if (time() - $otp_time > 300) { // หมดอายุ 5 นาที
        unset($_SESSION['otp']);
        echo "<script>alert('OTP หมดอายุ กรุณาขอใหม่'); window.location='forgot_password.php';</script>";
        exit;
    }

    if ($otp_input == $otp_session) {
        $_SESSION['verified'] = true;
        header("Location: reset_password.php");
        exit;
    } else {
        $error = "OTP ไม่ถูกต้อง";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ยืนยัน OTP</title>
<link rel="stylesheet" href="index.css"> 
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdf8e8]">
<div class="w-full max-w-md p-8 bg-white shadow-xl rounded-lg">
    <h2 class="text-2xl font-bold text-center mb-6">ยืนยัน OTP</h2>
    <?php if (!empty($error)) echo "<p class='text-red-500 text-center mb-4'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="otp" maxlength="6" placeholder="กรอกรหัส OTP" required
               class="w-full px-4 py-3 border border-gray-300 rounded-md mb-4">
        <button type="submit"
                class="w-full bg-[#DE5323] text-white py-2 rounded-md font-semibold hover:bg-[#C54820]">
            ยืนยันรหัส
        </button>
    </form>
</div>
</body>
</html>
