<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT * FROM customer WHERE customer_email = '$email' AND customer_password = '$password'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $customer = mysqli_fetch_assoc($result);

        $_SESSION['customer_id']   = $customer['customer_id'];
        $_SESSION['customer_name'] = $customer['customer_name'];
        $_SESSION['customer_email'] = $customer['customer_email'];

        header("Location: index.php");
        exit;
    } else {
        $error = "อีเมลหรือรหัสผ่านไม่ถูกต้อง";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sugar Bakery</title>
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="flex items-center justify-center min-h-screen bg-[#fdf8e8]">

    <div class=" login-box w-full max-w-md p-8 rounded-lg bg-white shadow-xl">
        <a href="index.php" class="absolute top-4 left-4 text-base text-gray-800 hover:text-red-500 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            ย้อนกลับ
        </a>
        <h2 class="text-2xl font-bold text-center mt-5 mb-14 text-gray-800">เข้าสู่ระบบ</h2>
        <!-- 🔻 แสดงกล่องแจ้งเตือนเมื่อรหัสผ่านผิด -->
        <?php if (!empty($error)) : ?>
            <div class="text-center text-sm text-red-600 mb-4 bg-red-100 border border-red-300 rounded-md py-2">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form action="" method="POST">
            
            <div class="mb-4">
                <label for="email" class="sr-only">อีเมล</label>
                <input type="email" id="email" name="email" placeholder="อีเมล" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-red-500">
            </div>

            <div class="mb-4 relative"> 
                <label for="password" class="sr-only">รหัสผ่าน</label>
                <input type="password" id="password" name="password" placeholder="รหัสผ่าน" required 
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
            <p class="text-right text-sm mb-4">
                <a href="forgot_password.php" class="text-red-500 font-semibold hover:text-red-700">ลืมรหัสผ่าน</a>
            </p>
            
            
            <button type="submit" 
                    class="w-full mt-3 py-2 bg-[#DE5323] text-[#ffff] font-semibold rounded-xl hover:bg-[#C54820] hover:text-white transition duration-150 border-[1px] border-[#DE5323]">
                เข้าสู่ระบบ
            </button>


        </form>

        <p class="text-center mt-6 text-sm">
            <span class="text-gray-600">หากยังไม่ได้สมัครสมาชิก</span> 
            <a href="register.php" class="text-red-500 font-semibold hover:text-red-700">สมัครที่นี่</a>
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
