<?php
session_start();
include 'config.php';

$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
$promos = $conn->query("SELECT * FROM promotion WHERE active = 1 ORDER BY start_date DESC");
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รวมโปรโมชั่น | Sugar Cloud</title>
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<style>
    .custom-clamp {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    white-space: normal;
}
</style>

<body class="bg-[#fdf8e8] text-[#5a3e2b] font-sans">
    <?php include "navber.php"; ?>
    <nav id="fixed-navbar" class="fixed top-0 w-full z-50 bg-[#ffffff] shadow-md py-4 
           opacity-0 -translate-y-full transition-all duration-500">
        <div class="flex gap-[50px] text-lg text-[#947455] justify-center">
            <div class="flex gap-5">
                <a href="product.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Product</a>
                <a href="bread.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Bread</a>
                <a href="cake.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Cake</a>
                <a href="cookie.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Cookie</a>
                <a href="dount.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Donut</a>
                <a href="drink.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Drinks</a>
                <a href="<?php echo $base_url; ?>User/basket.php" class=" relative"><svg
                        class="h-[27px] w-[30px] fill-[#975f44] hover:fill-[#f17e4c] transition duration-200"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path
                            d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z" />

                    </svg>
                    <div
                        class="cart-count text-[16px] text-white absolute -top-1/3 -right-[20%] bg-[#de5323] w-5 h-5 rounded-full flex items-center justify-center">
                        <?php
                        // 🚨 แก้เป็น: ตรวจสอบก่อนว่า $_SESSION['cart'] ถูกตั้งค่าและเป็น array หรือไม่
                        if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                            echo array_sum($_SESSION['cart']);
                        } else {
                            echo 0;
                        }
                        ?>
                    </div>
                </a>
            </div>
        </div>
    </nav>


    <div class="max-w-6xl mx-auto py-10 px-6">
        <h1 class="text-4xl font-bold text-center mb-10">🍪 โปรโมชั่นทั้งหมด</h1>

        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php while ($promo = $promos->fetch_assoc()): ?>
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition overflow-hidden">
                    <?php if (!empty($promo['promo_image'])): ?>
                        <a href="promotion_detail.php?id=<?= $promo['promo_id'] ?>">
                            <img src="<?php echo $base_url; ?>uploadimg/<?php echo $promo['promo_image']; ?>"
                                alt="<?= htmlspecialchars($promo['promo_name']) ?>"
                                class="w-[260px] h-[260px] object-cover rounded-t-[5px] transition-transform duration-500 ease-in-out hover:scale-105">
                        </a>
                    <?php else: ?>
                        <img src="<?= $base_url; ?>assets/images/no_images.jpg" alt="promotion_image"
                            class="w-full h-[260px] object-cover rounded-t-[5px]">
                    <?php endif; ?>

                    <div class="p-4">
                        <a href="promotion_detail.php?id=<?= $promo['promo_id'] ?>"
                            class="text-[22px] text-[#A13500] mt-[20px] ">
                            <h2 class="text-lg font-bold text-[#8B4513]"><?= htmlspecialchars($promo['promo_name']) ?></h2>
                        </a>
                        <p class="text-sm text-gray-600 mt-1">
                            📅 <?= date('d M Y', strtotime($promo['start_date'])) ?> -
                            <?= date('d M Y', strtotime($promo['end_date'])) ?>
                        </p>
                        <a href="promotion_detail.php?id=<?= $promo['promo_id'] ?>"
                            class="mt-3 inline-block text-[#C65B1A] font-semibold hover:underline">
                            ดูเพิ่มเติม →
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <!-- footer -->
    <?php include "footer.php"; ?>

    <!-- navbar ขึ้น -->
    <script src="<?php echo $base_url; ?>User/index1.js"></script>
    <script>
        document.querySelectorAll(".add-to-cart").forEach(btn => {
            btn.addEventListener("click", function () {
                let id = this.dataset.id;

                fetch("cart-add.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "id=" + id + "&qty=1"
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // อัปเดตจำนวนบนตะกร้า
                            document.querySelectorAll(".cart-count").forEach(function (el) {
                                el.textContent = data.cart_count;
                            })

                            // แจ้งเตือนเล็กๆ
                            showToast("เพิ่มสินค้าลงตะกร้าแล้ว!");
                        }
                    });
            });
        });

    </script>
    <script>
        function showToast(message) {
            const toast = document.getElementById("toast");
            const overlay = document.getElementById("overlay");

            toast.textContent = message;

            // แสดง overlay + toast
            overlay.classList.remove("hidden");
            toast.classList.remove("hidden");
            setTimeout(() => {
                toast.classList.add("opacity-100");
            }, 50); // หน่วงนิดเพื่อให้ transition ทำงาน

            // ซ่อนอัตโนมัติหลัง 1 วิ
            setTimeout(() => {
                toast.classList.remove("opacity-100");

                setTimeout(() => {
                    toast.classList.add("hidden");
                    overlay.classList.add("hidden");
                }, 500); // รอให้ fade out เสร็จ
            }, 1000);
        }
    </script>

</body>
<div id="overlay" 
     class="fixed inset-0 bg-black bg-opacity-50 hidden"></div>

</html>