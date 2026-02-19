<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fname   = trim($_POST['customer_name']);
    $lname   = trim($_POST['customer_sname']);
    $email   = trim($_POST['customer_email']);
    $password= trim($_POST['customer_password']);
    $phone   = trim($_POST['customer_phone']);
    $address = trim($_POST['customer_address']);

    $sql = "INSERT INTO customer (customer_name, customer_surname, customer_email, customer_password, customer_phone, customer_address) 
            VALUES ('$fname', '$lname', '$email', '$password', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('สมัครสมาชิกสำเร็จ!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาด กรุณาลองใหม่');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sugar Bakery - สมัครสมาชิก</title>
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdf8e8]">

    <div class="signup-box w-full max-w-md p-8 bg-white shadow-xl rounded-lg"> 
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">สมัครสมาชิก</h2>

        <a href="login.php" class="absolute top-4 left-4 text-base text-gray-800 hover:text-red-500 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            ย้อนกลับ
        </a>

        <form action="process_signup.php" method="POST" class="space-y-4">
            
            <div>
                <label for="first_name" class="sr-only">ชื่อ</label>
                <input type="text" id="first_name" name="first_name" placeholder="ชื่อ" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <div>
                <label for="last_name" class="sr-only">นามสกุล</label>
                <input type="text" id="last_name" name="last_name" placeholder="นามสกุล" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <div>
                <label for="email" class="sr-only">อีเมล</label>
                <input type="email" id="email" name="email" placeholder="อีเมล" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <div class = "relative">
                <label for="password" class="sr-only">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="รหัสผ่าน" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">

                <button type="button" id="togglePassword" 
                        class="absolute inset-y-0 right-0 top-1/2 transform -translate-y-1/2 flex items-center pr-3 focus:outline-none">
                    
                    <svg id="eye-icon" class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path id="eye-frame-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        <path id="slash-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6"></path>
                    </svg>

                </button>
            </div>

            <div>
                <label for="phone" class="sr-only">เบอร์โทรศัพท์</label>
                <input type="tel" id="phone" name="phone" placeholder="เบอร์โทรศัพท์" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <div class="mb-6">
                <label for="address" class="sr-only">ที่อยู่</label>
                <textarea id="address" name="address" placeholder="ที่อยู่" rows="3" required 
                          class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500 resize-none"></textarea>
            </div>
            
            <button type="submit" 
                    class="w-full py-3  bg-[#DE5323] text-[#ffff] font-semibold rounded-xl hover:bg-[#C54820] hover:text-white transition duration-150 border-[1px] border-[#DE5323]">
                สมัครสมาชิก
            </button>
        </form>

        <div class="flex items-center my-6">
            <div class="flex-grow border-t border-gray-300"></div>
            <span class="flex-shrink mx-4 text-gray-500">หรือ</span>
            <div class="flex-grow border-t border-gray-300"></div>
        </div>
        
        <p class="text-center text-sm">
            <span class="text-gray-600">หากสมัครสมาชิกสำเร็จแล้ว</span> 
            <a href="login.php" class="text-red-500 font-semibold hover:text-red-700">เข้าสู่ระบบที่นี่</a>
        </p>

    </div>
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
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