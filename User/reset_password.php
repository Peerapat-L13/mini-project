<?php
session_start();
include 'config.php';

if (empty($_SESSION['verified']) || empty($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

$email = $_SESSION['reset_email'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newpass = trim($_POST['password']);
    $confpass = trim($_POST['confirm']);

    if ($newpass == $confpass) {
        $sql = "UPDATE customer SET customer_password='$newpass' WHERE customer_email='$email'";
        if (mysqli_query($conn, $sql)) {
            unset($_SESSION['verified'], $_SESSION['otp'], $_SESSION['reset_email']);
            echo "<script>alert('เปลี่ยนรหัสผ่านสำเร็จ!'); window.location='login.php';</script>";
            exit;
        } else {
            $error = "เกิดข้อผิดพลาด กรุณาลองใหม่อีกครั้ง";
        }
    } else {
        $error = "รหัสผ่านไม่ตรงกัน";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>ตั้งรหัสผ่านใหม่</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdf8e8]">
<div class="w-full max-w-md p-8 bg-white shadow-xl rounded-lg relative">
    <h2 class="text-2xl font-bold text-center mb-6">ตั้งรหัสผ่านใหม่</h2>
    <?php if (!empty($error)) echo "<p class='text-red-500 text-center mb-4'>$error</p>"; ?>
    
    <form method="POST">

<!-- ช่องกรอกรหัสผ่านใหม่ -->
<div class="mb-4 relative"> 
    <input type="text" id="password" name="password" placeholder="รหัสผ่านใหม่" required 
        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500 pr-10">
    <!-- ลบปุ่มตาออก เพราะไม่ต้องการ toggle -->
</div>

<!-- ช่องยืนยันรหัสผ่าน -->
<div class="mb-6 relative"> 
    <input type="password" id="confirm" name="confirm" placeholder="ยืนยันรหัสผ่าน" required 
        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500 pr-10">
    
    <button type="button" id="togglePassword" 
            class="absolute inset-y-0 right-0 top-1/2 transform -translate-y-1/2 flex items-center pr-3 focus:outline-none">
                <svg id="eye-icon" class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path id="eye-frame-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    <path id="slash-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6"></path>
                </svg>
    </button>
</div>

        <!-- ปุ่มบันทึกรหัสผ่านใหม่ -->
        <button type="submit"
                class="w-full bg-[#DE5323] text-white py-2 rounded-md font-semibold hover:bg-[#C54820] transition">
            เปลี่ยนรหัสผ่าน
        </button>

    </form>
</div>

<!-- 🔹 Script แสดง/ซ่อนรหัสผ่าน -->
<script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('confirm'); // ช่องยืนยันรหัสผ่าน
        const slashIcon = document.getElementById('slash-icon'); // เส้นขีดฆ่า

        // สถานะเริ่มต้น: type="password" (ซ่อนรหัสผ่าน) แต่เราอยากให้เห็นตาไม่มีขีด
        // ดังนั้นโค้ดนี้จะทำหน้าที่สลับสถานะเมื่อผู้ใช้คลิก

        togglePassword.addEventListener('click', function (e) {
            // 1. สลับประเภทของ input
            const isPassword = passwordInput.getAttribute('type') === 'password';
            const newType = isPassword ? 'text' : 'password';
            passwordInput.setAttribute('type', newType);

            // 2. สลับไอคอน
            if (newType === 'text') {
                // เมื่อเปลี่ยนเป็น 'text' (แสดงรหัสผ่าน): ซ่อนขีดฆ่า
                slashIcon.classList.add('hidden'); 
            } else {
                // เมื่อเปลี่ยนเป็น 'password' (ซ่อนรหัสผ่าน): แสดงขีดฆ่า
                slashIcon.classList.remove('hidden'); 
            }
        });
</script>

</body>
</html>
