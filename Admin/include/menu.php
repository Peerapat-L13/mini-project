<header class="
    bg-white 
    sticky top-0 z-50 
    shadow-lg 
    transition-shadow duration-300
">
    <div class="flex items-center justify-center">
        <nav id="default-navbar" class="
            h-[100px] 
            flex justify-between items-center 
            w-[1300px] 
        ">
            <a href="<?php echo $base_url; ?>Admin/admin_home.php">
                <img src="<?php echo $base_url; ?>Picture/logo.png" class="h-[100px]" alt="Sugar Cloud Logo">
            </a>
            
            <div class="flex flex-row text-[18px] text-[#947455] ">
                <a href="<?php echo $base_url; ?>Admin/insert_product.php" class="block px-6 py-2 text-[#947455] hover:text-[#f17e4c] transition duration-200 font-bold">จัดการสินค้า</a>
                <a href="<?php echo $base_url; ?>Admin/manage.php" class="block px-6 py-2 text-[#947455]  hover:text-[#f17e4c] transition duration-200 font-bold">จัดการคำสั่งซื้อ</a>
                <a href="<?php echo $base_url; ?>Admin/Total_sales.php" class="block px-6 py-2 text-[#947455]  hover:text-[#f17e4c] transition duration-200 font-bold">ยอดขายทั้งหมด</a>
            </div>
        </nav>
    </div>
</header>