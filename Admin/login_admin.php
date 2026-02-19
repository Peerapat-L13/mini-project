<?php
session_start();
include 'config.php';

// เมื่อกดปุ่มล็อกอิน
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // ป้องกัน SQL Injection
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    // ตรวจสอบในฐานข้อมูล
    $sql = "SELECT * FROM admin WHERE username = '$username' AND password = '$password' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $admin = mysqli_fetch_assoc($result);
        $_SESSION['admin_id'] = $admin['admin_ID'];
        $_SESSION['admin_name'] = $admin['admin_name'];

        header("Location: admin_home.php");
        exit;
    } else {
        $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sugar Bakery</title>
    <link rel="icon" type="image/png" href="Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdf8e8]">

    <div class=" login-box w-full max-w-md p-8 rounded-lg bg-white shadow-xl">
        <h2 class="text-2xl font-bold text-center mt-5 mb-14 text-gray-800">เข้าสู่ระบบ</h2>
        <!-- 🔻 แสดงกล่องแจ้งเตือนเมื่อรหัสผ่านผิด -->
        <?php if (!empty($error)) : ?>
            <div class="text-center text-sm text-red-600 mb-4 bg-red-100 border border-red-300 rounded-md py-2">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form action="" method="POST">
            
            <div class="mb-4">
                <label for="username" class="sr-only">อีเมล</label>
                <input type="username" id="username" name="username" placeholder="Username" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <div class="mb-10 relative"> 
                <label for="password" class="sr-only">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="Password" required 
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
 
            <button type="submit" 
                    class="w-full mt-3 py-2 bg-[#DE5323] text-[#ffff] font-semibold rounded-xl hover:bg-[#C54820] hover:text-white transition duration-150 border-[1px] border-[#DE5323]">
                เข้าสู่ระบบ
            </button>


        </form>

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
