<?php
session_start();
include 'config.php';

$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
$sql = "SELECT category_id, category_name FROM category";
$categories = $conn->query($sql);

//ดึงข้อมูล product
$quary = mysqli_query($conn,"SELECT p.*,c.category_name FROM product p JOIN category c on p.category_id = c.category_id");
$rows = mysqli_num_rows($quary);

$best_seller_sql = "SELECT *
    FROM (
        SELECT p.product_id, p.product_name, p.product_image, p.product_price, 
               p.product_detail, c.category_name,
               SUM(od.qty) AS total_sold
        FROM order_detail od
        JOIN product p ON od.product_id = p.product_id
        JOIN category c ON p.category_id = c.category_id
        JOIN TBL_order o ON od.order_id = o.order_ID
        WHERE o.order_status_ID = 2
        GROUP BY p.product_id, p.product_name, p.product_image, p.product_price, p.product_detail, c.category_name
        ORDER BY total_sold DESC
        LIMIT 8
    ) AS top8
";

$result = mysqli_query($conn, $best_seller_sql);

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
<style>
    .custom-clamp {
    overflow: hidden;
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    white-space: normal;
}
</style>
<body>
    <?php include "navber.php"; ?>

    <!-- navbar ลอย -->
<nav id="fixed-navbar" 
    class="fixed top-0 w-full z-50 bg-[#ffffff] shadow-md py-4 
           opacity-0 -translate-y-full transition-all duration-500">
    <div class="flex gap-[50px] text-lg text-[#947455] justify-center">
        <div class="flex gap-5">
            <a href="product.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Product</a>
            <a href="bread.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Bread</a>
            <a href="cake.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Cake</a>
            <a href="cookie.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Cookie</a>
            <a href="dount.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Donut</a>
            <a href="drink.php" class="font-bold hover:text-[#f17e4c] transition duration-200">Drinks</a>
            <a href="<?php echo $base_url; ?>User/basket.php" class=" relative"><svg class="h-[27px] w-[30px] fill-[#975f44] hover:fill-[#f17e4c] transition duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>  
                
                </svg>
                <div class="cart-count text-[16px] text-white absolute -top-1/3 -right-[20%] bg-[#de5323] w-5 h-5 rounded-full flex items-center justify-center">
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


    <!-- รูปยาว -->
    <div class="w-full h-[557px]">
        <div class="swiper shadow-lg overflow-hidden">
            <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide">
            <img src="<?php echo $base_url; ?>User/PL-4.png" alt="Cake 1" class="w-full object-cover">
            </div>

            <!-- Slide 2 -->
            <div class="swiper-slide">
            <img src="<?php echo $base_url; ?>User/PL-2.png" alt="Cake 2" class="w-full object-cover">
            </div>

            <!-- Slide 3 -->
            <div class="swiper-slide">
            <img src="<?php echo $base_url; ?>User/PL-3.png" alt="Cake 3" class="w-full object-cover">
            </div>

            <div class="swiper-slide">
            <img src="<?php echo $base_url; ?>User/PL-1.png" alt="Cake 4" class="w-full object-cover">
            </div>
        </div>

        <!-- ปุ่มเลื่อน -->
            <div class="swiper-button-next text-yellow-500"></div>
            <div class="swiper-button-prev text-yellow-500"></div>

            <!-- จุด indicator -->
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <section class="h-[219px] flex items-center justify-center">
        <div class="flex flex-col items-center">
            <div class="text-[40px] text-[#85482A]">
                Sugar Cloud
            </div>
            <div class="text-[22px] text-[#A06B2E]">
                อร่อยให้หก สกปรกให้สิบ by กลาง
            </div>
        </div>
    </section>

    <!-- หมวดหมู่ -->
    <section class="h-full">
        <div class="pt-[40px] pb-[60px]">
            <div class="flex flex-row justify-center gap-[30px] mb-[40px]">
                <div class="flex flex-col items-center">
                    <a href="<?php echo $base_url; ?>User/product.php"><img src="<?php echo $base_url; ?>Picture/Product.png" alt="ไฟล์เสีย" class="w-[390px] h-[271px] rounded-[30px] mb-[20px]"></a>
                    <a href="<?php echo $base_url; ?>User/product.php" class="text-[18px] text-[#975F44] hover:underline hover:text-[#f17e4c]">สินค้าทั้งหมด (Products)</a>    
                </div>
                <div class="flex flex-col items-center">
                    <a href="<?php echo $base_url; ?>User/bread.php"><img src="<?php echo $base_url; ?>Picture/bread.png" alt="ไฟล์เสีย" class="w-[390px] h-[271px] rounded-[30px] mb-[20px]"></a>
                    <a href="<?php echo $base_url; ?>User/bread.php" class="text-[18px] text-[#975F44] hover:underline hover:text-[#f17e4c]">ขนมปัง (Bread)</a>    
                </div>
                <div class="flex flex-col items-center">
                    <a href="<?php echo $base_url; ?>User/cookie.php"><img src="<?php echo $base_url; ?>Picture/cookie.png" alt="ไฟล์เสีย" class="w-[390px] h-[271px] rounded-[30px] mb-[20px]"></a>
                    <a href="<?php echo $base_url; ?>User/cookie.php" class="text-[18px] text-[#975F44] hover:underline hover:text-[#f17e4c]">คุกกี้ (Cookie)</a>   
                </div>
            </div>
            <div class="flex flex-row justify-center gap-[30px]">
                <div class="flex flex-col items-center">
                    <a href="<?php echo $base_url; ?>User/drink.php"><img src="<?php echo $base_url; ?>Picture/drink.png" alt="ไฟล์เสีย" class="w-[390px] h-[271px] rounded-[30px] mb-[20px]"></a>
                    <a href="<?php echo $base_url; ?>User/drink.php" class="text-[18px] text-[#975F44] hover:underline hover:text-[#f17e4c]">เครื่องดื่ม (Drinks)</a>
                </div>
                <div class="flex flex-col items-center">
                    <a href="<?php echo $base_url; ?>User/cake.php"><img src="<?php echo $base_url; ?>Picture/cake.png" alt="ไฟล์เสีย" class="w-[390px] h-[271px] rounded-[30px] mb-[20px]"></a>
                    <a href="<?php echo $base_url; ?>User/cake.php" class="text-[18px] text-[#975F44] hover:underline hover:text-[#f17e4c]">เค้ก (Cake)</a>   
                </div>
                <div class="flex flex-col items-center">
                    <a href="<?php echo $base_url; ?>User/dount.php"><img src="<?php echo $base_url; ?>Picture/donut.png" alt="ไฟล์เสีย" class="w-[390px] h-[271px] rounded-[30px] mb-[20px]"></a>
                    <a href="<?php echo $base_url; ?>User/dount.php" class="text-[18px] text-[#975F44] hover:underline hover:text-[#f17e4c]">โดนัท (Donut)</a>
                </div>
            </div>
        </div>
    </section>

    <!-- สินค้าขายดี -->
    <section class="h-full   bg-[#FFF2CC]">
        <div class="pt-[60px] pb-[60px] flex flex-col items-center">
            <div class="text-[32px] mb-[48px]">
                Best Seller
            </div>
            <!-- รายการสินค้า -->
            <div class="grid grid-cols-4 gap-x-[30px] gap-y-[20px]">
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="flex flex-col items-center border-[1px] border-solid border-[#D9D9D9] group/card relative overflow-hidden">
                            <div class="absolute top-0 left-0 bg-[#FFA500] text-white text-[14px] px-2 rounded-br-md z-30">
                                Best Seller
                            </div>
                            <a href="<?php echo $base_url; ?>User/product-detail.php?id=<?php echo $row['product_id']; ?>"><img src="../uploadimg/<?php echo $row['product_image']; ?>" 
                                alt="<?php echo htmlspecialchars($row['product_name']); ?>" 
                                class="w-[260px] h-[260px] rounded-t-[5px] transition-transform duration-500 ease-in-out  group-hover/card:scale-105 z-10 object-cover"></a>
                            <div class="h-[200px] w-[260px] bg-white flex flex-col items-center rounded-b-[5px]">
                                <a href="<?php echo $base_url; ?>User/product-detail.php?id=<?php echo $row['product_id']; ?>" class="text-[22px] text-[#A13500] mt-[20px] ">
                                    <?php echo htmlspecialchars($row['product_name']); ?>
                                </a>
                                <p class="w-[220px] text-[#a06b2e] mb-[4px] text-[14px] text-center custom-clamp h-[42px]">
                                    <?php echo htmlspecialchars($row['product_detail']); ?>
                                </p>  
                                <span class="text-[20px] text-[#FF5900] mb-[10px]">
                                    ฿<?php echo number_format($row['product_price'], 2); ?>
                                </span>   
                                <button 
                                    class="add-to-cart text-[14px] w-[113px] h-[35px] border-[1px] border-[#de5323] rounded-[45px] 
                                    text-[#de5323] flex flex-row items-center justify-center group/button hover:bg-[#de5323]" 
                                    data-id="<?php echo $row['product_id']; ?>">
                                    
                                    <svg class="h-[20px] w-[23px] fill-[#de5323] group-hover/button:fill-[#fff] transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                        <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>
                                    </svg>
                                    <span class="group-hover/button:text-white">สั่งซื้อสินค้า</span>
                                </button>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-gray-500 col-span-4">❌ ยังไม่มีสินค้าขายดี</p>
                <?php endif; ?>
            </div>
            <div class="flex justify-end w-[1136.4px] mt-[15px]">
                <button class="text-[14px] px-[12px] py-[6px] border-[1px] border-[#de5323] rounded-[45px] text-[#de5323] bg-white hover:bg-[#de5323] hover:text-white" onclick="location.href = 'best_seller.php';" type="button">
                    ดูเพิ่มเติม 
                </button>
             </div>
        </div>
    </section>
    
    <!-- footer -->
    <?php include "footer.php"; ?>

    <!-- navbar ขึ้น -->
    <script src="<?php echo $base_url; ?>User/index1.js"></script>
        <script>
document.querySelectorAll(".add-to-cart").forEach(btn => {
    btn.addEventListener("click", function() {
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
                document.querySelectorAll(".cart-count").forEach(function(el) {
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

<!-- Toast แจ้งเตือน -->
<div id="toast" 
     class="fixed top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 
            hidden bg-[#f3e5ab] text-[#4b2e05] px-8 py-4 rounded-2xl shadow-2xl 
            text-lg font-semibold border border-[#d2b48c]
            opacity-0 transition-all duration-500 z-50">
    เพิ่มสินค้าลงตะกร้าแล้ว!
</div>
</html>