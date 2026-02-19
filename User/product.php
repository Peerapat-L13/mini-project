<?php
session_start();
include 'config.php';

// ตั้งค่าจำนวนสินค้าต่อหน้า
$limit = 16;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// เรียงตาม (sort)
$sort_option = isset($_GET['sort']) ? $_GET['sort'] : 'popular';

switch ($sort_option) {
    case 'price-asc':
        $order_by = "p.product_price ASC";
        break;
    case 'price-desc':
        $order_by = "p.product_price DESC";
        break;
    default:
        $order_by = "sold_qty DESC"; // เรียงตามสินค้าขายดี
        break;
}
// ✅ หาสินค้าขายดี top 12
$top_sql = "SELECT p.product_id
            FROM product p
            LEFT JOIN order_detail od ON p.product_id = od.product_id
            GROUP BY p.product_id
            ORDER BY COALESCE(SUM(od.qty), 0) DESC
            LIMIT 12";
$top_result = mysqli_query($conn, $top_sql);

$best_sellers = [];
while ($row = mysqli_fetch_assoc($top_result)) {
    $best_sellers[] = $row['product_id'];
}
// ✅ นับจำนวนสินค้าทั้งหมด (ต้องนับหลัง GROUP BY)
$count_sql = "SELECT COUNT(*) AS total 
FROM (
    SELECT p.product_id
    FROM product p
    LEFT JOIN order_detail od ON p.product_id = od.product_id
    GROUP BY p.product_id
) AS sub
";
$count_result = mysqli_query($conn, $count_sql);
$totalRows = mysqli_fetch_assoc($count_result)['total'];
$totalPages = ceil($totalRows / $limit);

// ✅ ดึงข้อมูลสินค้าตามหน้า
$sql = "SELECT p.product_id, p.product_name, p.product_image, p.product_price, p.product_detail, c.category_name,
       COALESCE(SUM(od.qty), 0) AS sold_qty
FROM product p
JOIN category c ON p.category_id = c.category_id
LEFT JOIN order_detail od ON p.product_id = od.product_id
GROUP BY p.product_id, p.product_name, p.product_image, p.product_price, p.product_detail, c.category_name
ORDER BY $order_by
LIMIT $limit OFFSET $offset
";
$quary = mysqli_query($conn, $sql);
$rows = mysqli_num_rows($quary);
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


    <!-- สินค้าทั้งของหมวดหมู่ -->
    <section class="h-full bg-[#fdf8e8] flex justify-center">
        <div class="w-[1170px] flex flex-col mt-[20px]">
            <nav aria-label="breadcrumb" class="ml-[30px]">
                <ol class="breadcrumb">
                    <li><a href="index.php">หน้าแรก</a></li>
                    <li><a href="#">สินค้าทั้งหมด</a></li>
                </ol>
            </nav>
            <div class="pt-[20px] pb-[60px] flex flex-col items-center">
                <!-- หมวดหมู่ขนม -->
                <div class="text-[40px] mb-[40px] text-[#85482a]">
                    Product
                </div>
                <!-- รายเอียด -->
                <div class="text-[#a06b2e] text-[18px] text-center mb-[1rem] px-[30px]">
                    Sugar Cloud ของเรา คือเมนูสุดฮิตที่ทุกคนหลงรัก ด้วยเนื้อสัมผัสที่เบา ฟู นุ่มเด้ง เหมือนปุยเมฆจริงๆ อบใหม่สดๆ ทุกวันจากวัตถุดิบคุณภาพ คัดสรรมาเพื่อมอบความสุขให้กับคุณ
                    ไม่ว่าจะเลือกทานแบบออริจินัล หรือแบบมีไส้และรสชาติที่คุณชื่นชอบ Sugar Cloud ก็พร้อมจะเป็นเมนูที่เติมเต็มความสุขในทุกช่วงเวลาของคุณ ให้วันธรรมดากลายเป็นวันที่แสนพิเศษ...เหมือนลอยอยู่บนสวรรค์แห่งความอร่อย!
                </div>
                <!-- ***** แถบค้นหาสินค้า -->
                <div class="flex justify-between items-center mb-[40px] w-[1120px]">
                    <div class="font-bold text-yellow-900 text-[18px]">
                    พบสินค้า <?= $totalRows ?> ชิ้น
                    </div>
                    <!-- เรียงสินค้า -->
                    <div class="flex items-center space-x-2">
                        <label for="sort" class="text-[18px] text-yellow-900">เรียงตาม</label>
                        <form method="get" id="sortForm" action="product.php">
                            <select name="sort" id="sort"
                                class="border border-gray-300 rounded-md text-sm px-2 py-1"
                                onchange="document.getElementById('sortForm').submit()">
                                <option value="popular" <?= ($sort_option == "popular") ? "selected" : "" ?>>ความน่าสนใจ</option>
                                <option value="price-asc" <?= ($sort_option == "price-asc") ? "selected" : "" ?>>ราคาต่ำ → สูง</option>
                                <option value="price-desc" <?= ($sort_option == "price-desc") ? "selected" : "" ?>>ราคาสูง → ต่ำ</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- สินค้า 1 -->
                <div class="grid grid-cols-4 gap-x-[30px] gap-y-[20px]">
                        <?php if($rows > 0): ?>
                            <?php while($product = mysqli_fetch_assoc($quary)): ?>
                    <div class="flex flex-col items-center border-[1px] border-solid border-[#D9D9D9] group/card relative overflow-hidden">
                        
                        <!-- ป้าย Best Seller -->
                        <?php if (in_array($product['product_id'], $best_sellers)): ?>
                            <div class="absolute top-0 left-0 bg-[#FFA500] text-white text-[14px] px-2 rounded-br-md z-30">
                                Best Seller
                            </div>
                        <?php endif; ?>
                        
                        <?php   if(!empty($product['product_image'])):    ?>
                                                <a href="<?php echo $base_url; ?>User/product-detail.php?id=<?php echo $product['product_id']; ?>"><img src="<?php echo $base_url; ?>uploadimg/<?php echo $product['product_image']?>" alt="product_image" class="w-[260px] h-[260px] rounded-t-[5px] transition-transform duration-500 ease-in-out  hover:scale-105"></a>
                                            <?php   else:    ?>
                                                <img src="<?php echo $base_url; ?>assets/images/no_images.jpg" alt="product_image" class="w-[260px] h-[260px] rounded-t-[5px] transition-transform duration-500 ease-in-out  hover:scale-105">
                                            <?php   endif;   ?>
                        <div class="h-[200px] w-[260px] bg-white flex flex-col items-center rounded-b-[5px]">
                            <a href="" class="text-[22px] text-[#694e41] mt-[20px] "><?php echo $product['product_name'] ?> </a>
                            <p class="w-[220px] text-[#a06b2e] mb-[4px] text-[14px] text-center custom-clamp h-[42px]"><?php echo nl2br($product['product_detail']) ?></p>  
                            <span class="text-[20px] text-[#FF5900] mb-[10px]">฿<?php echo number_format($product['product_price'], 2); ?></span>   
                            <button 
                                class="add-to-cart text-[14px] w-[113px] h-[35px] border-[1px] border-[#de5323] rounded-[45px] 
                                text-[#de5323] flex flex-row items-center justify-center group/button hover:bg-[#de5323]" 
                                data-id="<?php echo $product['product_id']; ?>">
                                
                                <svg class="h-[20px] w-[23px] fill-[#de5323] group-hover/button:fill-[#fff] transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                    <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>
                                </svg>
                                <span class="group-hover/button:text-white">สั่งซื้อสินค้า</span>
                            </button>
                        </div>
                    </div>
                        <?php endwhile ?>
                    <?php endif ?>
                    
            </div>
            <div class="flex justify-center my-6">
                <nav class="inline-flex items-center space-x-1">
                    <!-- ปุ่ม First -->
                    <a href="?page=1&sort=<?= $sort_option ?>" 
                    class="px-3 py-1 border rounded <?= ($page == 1) ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-yellow-100' ?>">First</a>

                    <!-- ปุ่มก่อนหน้า -->
                    <a href="?page=<?= max(1, $page - 1) ?>&sort=<?= $sort_option ?>" 
                    class="px-3 py-1 border rounded <?= ($page == 1) ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-yellow-100' ?>">‹</a>

                    <!-- เลขหน้า -->
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=<?= $i ?>&sort=<?= $sort_option ?>"
                        class="px-3 py-1 border rounded <?= ($i == $page) ? 'bg-gray-300 font-bold' : 'hover:bg-yellow-100' ?>">
                        <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <!-- ปุ่มถัดไป -->
                    <a href="?page=<?= min($totalPages, $page + 1) ?>&sort=<?= $sort_option ?>" 
                    class="px-3 py-1 border rounded <?= ($page == $totalPages) ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-yellow-100' ?>">›</a>

                    <!-- ปุ่ม Last -->
                    <a href="?page=<?= $totalPages ?>&sort=<?= $sort_option ?>" 
                    class="px-3 py-1 border rounded <?= ($page == $totalPages) ? 'text-gray-300 cursor-not-allowed' : 'hover:bg-yellow-100' ?>">Last</a>
                </nav>
            </div>


        </div>
    </section>
    

    <!-- footer -->
    <?php include "footer.php"; ?>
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
    เพิ่มสินค้าลงตะกร้าแล้ว
</div>
</html>