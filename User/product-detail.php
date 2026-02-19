<?php
session_start();
include 'config.php';

// เชื่อมต่อ DB

$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// รับค่า product_id จาก URL เช่น product_detail.php?id=5
if (!isset($_GET['id'])) {
    echo "❌ ไม่พบสินค้า";
    exit;
}
$product_id = (int)$_GET['id'];

// ดึงข้อมูลสินค้า
$sqlll = "SELECT category_id, category_name FROM category";
$categories = $conn->query($sqlll); 
$sql = "SELECT p.*,c.category_name FROM product p JOIN category c on p.category_id = c.category_id WHERE p.product_id = $product_id LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows === 0) {
    echo "❌ ไม่พบสินค้านี้";
    exit;
}
$product = $result->fetch_assoc();

$category_id = $product['category_id'];
$related_sql = "SELECT * FROM product 
                WHERE category_id = $category_id 
                AND product_id != $product_id 
                ORDER BY RAND()
                LIMIT 4";  // เอามาโชว์แค่ 4 ชิ้น
$related_result = $conn->query($related_sql);
$eiei = "SELECT * FROM product
        WHERE category_id = $category_id ";
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['product_name']; ?> | Sugar Bakery</title>
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="">

    <!-- Navbar -->
    <?php include "navber.php"; ?>

    <section class="h-full bg-[#fdf8e8] flex justify-center">
        <div class="w-[1170px] flex flex-col mt-[20px]">
            <nav aria-label="breadcrumb" class="ml-[30px]">
                <ol class="breadcrumb">
            <li><a href="index.php" class="hover:underline text-[16px]">หน้าแรก</a></li>
            <li><a href="product.php" class="hover:underline text-[16px]"> สินค้าทั้งหมด</a></li>
            <li><a href=" <?php echo htmlspecialchars($product['category_name']); ?>.php" class="hover:underline text-[16px]"><?php echo htmlspecialchars($product['category_name']); ?></a></li>
            <li><a href="" class="text-[16px] hover:underline"> <?php echo htmlspecialchars($product['product_name']); ?></a></li>
            </ol>
            </nav>
            <div class="pt-[20px] pb-[60px] flex flex-col items-start  ml-[30px]">
                <div class="flex flex-row">
                    <img src="../uploadimg/<?php echo $product['product_image']; ?>" class="h-[400px] w-[400px] border-[1px] border-[#D9D9D9] border-solid" alt="">
                    <div class="ml-[30px]">   
                        <h1 class="text-[40px] text-[#85482a] mb-[30px]">
                            <?php echo htmlspecialchars($product['product_name']); ?>
                        </h1>
                        <p class="text-[#a06b2e] text-[18px] mb-[30px]">
                            <?php echo nl2br(htmlspecialchars($product['product_detail'])); ?>
                        </p>
                        <div class="w-full h-[2px] bg-[#d1d1d1] mb-[30px]">
                        </div>
                        <span class="text-[22px] text-[#f17e4c] mb-[10px]">฿<?php echo number_format($product['product_price'], 2); ?></span> 
                        <div class="flex flex-row items-center mb-[30px]">
                            <span class="text-[18px] font-bold text-[#947455] mr-[50px]">จำนวน</span>
                                <div class="flex border border-gray-300 rounded-md overflow-hidden shadow-sm">
                                    <div class="flex items-center justify-center">
                                        <button type="button" class="w-10 h-10 flex items-center justify-center text-xl font-semibold text-gray-600 bg-gray-50 hover:bg-gray-100 transition duration-150 border-r minus-btn">-</button>
                                        <input type="number" id="qty-input" class="w-12 h-10 text-center text-lg font-semibold text-[#947455] focus:outline-none bg-white"
                                            value="1" min="1">
                                        <button type="button" class="w-10 h-10 flex items-center justify-center text-xl font-semibold text-gray-600 bg-gray-50 hover:bg-gray-100 transition duration-150 border-l plus-btn">+</button>
                                    </div>
                                </div>
                        </div>
                        
                        <button 
                            class="add-to-cart bg-[#fff] text-[14px] w-[302px] h-[44px] border-[1px] border-[#de5323] rounded-[45px] text-[#de5323] flex flex-row items-center justify-center group hover:bg-[#de5323] mb-[20px]" 
                            data-id="<?php echo $product['product_id']; ?>">

                            <svg class="h-[20px] w-[23px] fill-[#de5323] group-hover:fill-[#fff] transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                                <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>
                            </svg>
                            <span class="group-hover:text-white">สั่งซื้อสินค้า</span>
                        </button>

                        <div>
                            <?php if ($eiei == 1): ?>
                            <a href="bread.php">
                            <?php elseif ($eiei == 2): ?>
                            <a href="cake.php">
                            <?php elseif ($eiei == 3): ?>
                            <a href="cookie.php">
                            <?php elseif ($eiei == 4): ?>
                            <a href="dount.php">
                            <?php elseif ($eiei == 5): ?>
                            <a href="drink.php">
                            <?php endif; ?>

                            หมวดหมู่ : <?= htmlspecialchars($product['category_name']); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- เส้นตัด -->
            <div class="w-full bg-[#d1d1d1] h-[2px] ml-[30px]">
            </div>
        <div class="ml-[30px] my-[30px] text-[22px] text-[#85482a]">
                สินค้าที่เกี่ยวข้อง
            <div class="grid grid-cols-4 gap-x-[30px] gap-y-[20px] mt-[20px] mb-[60px]">
                <?php while($related = $related_result->fetch_assoc()): ?>
                <div class="flex flex-col items-center border-[1px] border-solid border-[#D9D9D9]">
                        <a href="product-detail.php?id=<?php echo $related['product_id']; ?>" 
                        class="flex flex-col items-center border-[1px] border-solid border-[#D9D9D9]">
                            <img src="../uploadimg/<?php echo $related['product_image']; ?>" 
                                alt="<?php echo htmlspecialchars($related['product_name']); ?>" 
                                class="w-full h-[253px] rounded-t-[5px] transition-transform duration-500 ease-in-out  hover:scale-105 ">
                        <div class="w-full bg-white flex flex-col items-center  rounded-b-[5px] pb-[15px]">
                        <p class="text-[22px] text-[#A13500] mt-[20px]">
                                <?php echo htmlspecialchars($related['product_name']); ?>
                        </p>
                        </div>
                        </a>
                  </div>
                <?php endwhile; ?>
            </div>       
        </div>
    </section>

    <!-- Footer -->
    <?php include "footer.php"; ?>

    
    <script>
document.addEventListener("DOMContentLoaded", function () {
    const minusBtn = document.querySelector(".minus-btn");
    const plusBtn  = document.querySelector(".plus-btn");
    const qtyInput = document.getElementById("qty-input");
    const addBtn   = document.querySelector(".add-to-cart");

    // ✅ ปุ่มเพิ่ม/ลดจำนวน
    plusBtn.addEventListener("click", () => {
        qtyInput.value = parseInt(qtyInput.value) + 1;
    });

    minusBtn.addEventListener("click", () => {
        if (parseInt(qtyInput.value) > 1) {
            qtyInput.value = parseInt(qtyInput.value) - 1;
        }
    });

    // ✅ ปุ่มเพิ่มลงตะกร้า
    addBtn.addEventListener("click", function() {
        let id = this.dataset.id;
        let qty = parseInt(qtyInput.value);

        fetch("cart-add.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "id=" + id + "&qty=" + qty
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                document.querySelectorAll(".cart-count").forEach(el => {
                    el.textContent = data.cart_count;
                });
                showToast("เพิ่มสินค้าลงตะกร้าแล้ว!");
            } else {
                showToast("เกิดข้อผิดพลาด!");
            }
        });
    });
});

function showToast(message) {
    const toast = document.getElementById("toast");
    const overlay = document.getElementById("overlay");

    toast.textContent = message;
    overlay.classList.remove("hidden");
    toast.classList.remove("hidden");

    setTimeout(() => toast.classList.add("opacity-100"), 50);

    setTimeout(() => {
        toast.classList.remove("opacity-100");
        setTimeout(() => {
            toast.classList.add("hidden");
            overlay.classList.add("hidden");
        }, 500);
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
