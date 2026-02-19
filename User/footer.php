<footer class="relative w-full bg-[#f9e07f] overflow-hidden">
    <!-- วงกลม -->
        <div class="absolute left-0 bottom-0 w-[230px] h-[230px] bg-[#c8f0f7] rounded-tr-full"></div>
        <div class="absolute  bottom-0 w-[550px] h-[550px] bg-[#c8f0f7] rounded-full  translate-y-[60%] -right-[200px] -top-[500px]"></div>
        <div class="absolute bottom-0 w-[520px] h-[520px] bg-[#c8f0f7] rounded-full  translate-y-1/3  translate-x-[5%] right-0"></div>
        <div class="absolute -bottom-0 w-[550px] h-[550px] bg-[#c8f0f7] rounded-full  translate-y-[60%] right-14"></div>
    <!-- ข้อมูลร้าน -->
    <div class="relative z-10 max-w-7xl mx-auto py-12 grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="text-sm leading-relaxed">
        <div class="space-y-3">
            <p>
            <span class="font-bold">Sugar Cloud (ชูการ์ คลาวด์)</span><br>
            แบรนด์เบเกอรี่โฮมเมด<br>
            ขนมหวานสูตรต้นตำรับ SINCE 2005</p>
            <p>1381 ถ. ประชาราษฎร์สาย1 แขวงวงศ์สว่าง<br>
            บางซื่อ กรุงเทพมหานคร 10800
            </p>
            <p>สั่งซื้อเบเกอรี่ เครื่องดื่ม<br>
            Tel : 061-904-2106
            </p>
            <p>เวลาทำการ เปิดทุกวัน: 09:00 - 18:00 น.</p>
        </div>
        </div>
        <!-- เมนู -->
        <div>
            <h3 class="font-bold text-lg mb-2">Product & Service</h3>
            <ul class="space-y-1 text-sm">
                <li><a href="<?php echo $base_url; ?>User/bread.php">Bread</a></li>
                <li><a href="<?php echo $base_url; ?>User/cake.php">Cake</a></li>
                <li><a href="<?php echo $base_url; ?>User/cookie.php">Cookie</a></li>
                <li><a href="<?php echo $base_url; ?>User/dount.php">Donut</a></li>
                <li><a href="<?php echo $base_url; ?>User/drink.php">Drink</a></li>
            </ul>
        <h3 class="font-bold text-lg mt-6 mb-2">Company</h3>
        <ul class="space-y-1 text-sm">
            <li><a href="<?php echo $base_url; ?>User/index.php">About Us</a></li>
            <li><a href="#">Contact Us</a></li>
        </ul>
        </div>
        <!-- โลโก้ -->
        <div class="flex items-center justify-center z-100">
            <img src="../Picture/logo.png" alt="Logo" 
                class="w-[500px] max-w-none h-auto object-contain scale-150">
        </div>
    </div>
</footer>
