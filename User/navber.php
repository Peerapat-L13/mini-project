    <header>
        <!-- แถบบนสุด -->
        <div class="bg-[#947455] h-[66px]">
        </div>

        <div class="flex items-center justify-center bg-white">
            <nav id="default-navbar" class="bg-[#ffffff] h-[130px] flex justify-between items-center w-[1150px]">
                <a href="<?php echo $base_url; ?>User/index.php"><img src="<?php echo $base_url; ?>Picture/logo.png" class="h-[130px]" alt="Sugar Cloud Logo"></a>
                <div class="flex flex-row gap-[30px] text-[18px] text-[#947455] sticky top-0 z-50">
                    <div class="relative group">
                        <a href="<?php echo $base_url; ?>User/product.php" class="hover:text-[#f17e4c] transition duration-200"><div class="font-bold">Products</div></a>
                        <!-- drop down -->
                        <div class="absolute hidden group-hover:block top-full -left-2 w-40 bg-white shadow-lg rounded-md z-50 border border-gray-100">
                            <a href="<?php echo $base_url; ?>User/bread.php" class="block px-4 py-2 text-sm text-[#947455] hover:bg-[#f3f3f3] hover:text-[#f17e4c] transition duration-200">Bread</a>
                            <a href="<?php echo $base_url; ?>User/cake.php" class="block px-4 py-2 text-sm text-[#947455] hover:bg-[#f3f3f3] hover:text-[#f17e4c] transition duration-200">Cake</a>
                            <a href="<?php echo $base_url; ?>User/cookie.php" class="block px-4 py-2 text-sm text-[#947455] hover:bg-[#f3f3f3] hover:text-[#f17e4c] transition duration-200">Cookie</a>
                            <a href="<?php echo $base_url; ?>User/dount.php" class="block px-4 py-2 text-sm text-[#947455] hover:bg-[#f3f3f3] hover:text-[#f17e4c] transition duration-200">Donut</a>
                        </div>
                    </div>
                    
                    
                    <a href="<?php echo $base_url; ?>User/drink.php" class="hover:text-[#f17e4c] transition duration-200"><div class="font-bold">Drinks</div></a>

                    <div class="relative group">
                        <a href="promotion.php" class="hover:text-[#f17e4c] transition duration-200"><div class="font-bold">Promotion</div></a>
                    </div>
                    
                    <a href="<?php echo $base_url; ?>User/user-info.php"><svg class="h-[27px] w-[30px] fill-[#975f44] hover:fill-[#f17e4c] transition duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><path d="M240 192C240 147.8 275.8 112 320 112C364.2 112 400 147.8 400 192C400 236.2 364.2 272 320 272C275.8 272 240 236.2 240 192zM448 192C448 121.3 390.7 64 320 64C249.3 64 192 121.3 192 192C192 262.7 249.3 320 320 320C390.7 320 448 262.7 448 192zM144 544C144 473.3 201.3 416 272 416L368 416C438.7 416 496 473.3 496 544L496 552C496 565.3 506.7 576 520 576C533.3 576 544 565.3 544 552L544 544C544 446.8 465.2 368 368 368L272 368C174.8 368 96 446.8 96 544L96 552C96 565.3 106.7 576 120 576C133.3 576 144 565.3 144 552L144 544z"/></svg></a>
                    <a href="<?php echo $base_url; ?>User/basket.php" class=" relative"><svg class="h-[27px] w-[30px] fill-[#975f44] hover:fill-[#f17e4c] transition duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640">
                        <path d="M24 48C10.7 48 0 58.7 0 72C0 85.3 10.7 96 24 96L69.3 96C73.2 96 76.5 98.8 77.2 102.6L129.3 388.9C135.5 423.1 165.3 448 200.1 448L456 448C469.3 448 480 437.3 480 424C480 410.7 469.3 400 456 400L200.1 400C188.5 400 178.6 391.7 176.5 380.3L171.4 352L475 352C505.8 352 532.2 330.1 537.9 299.8L568.9 133.9C572.6 114.2 557.5 96 537.4 96L124.7 96L124.3 94C119.5 67.4 96.3 48 69.2 48L24 48zM208 576C234.5 576 256 554.5 256 528C256 501.5 234.5 480 208 480C181.5 480 160 501.5 160 528C160 554.5 181.5 576 208 576zM432 576C458.5 576 480 554.5 480 528C480 501.5 458.5 480 432 480C405.5 480 384 501.5 384 528C384 554.5 405.5 576 432 576z"/>  
                        
                        </svg>
                        <div class="cart-count text-[16px] text-white absolute -top-1/3 -right-[20%] 
                        bg-[#de5323] w-5 h-5 rounded-full flex items-center justify-center">
                        <?php 
                            if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
                                echo array_sum($_SESSION['cart']);
                            } else {
                                echo 0; 
                            }
                        ?>
                    </div>
                    </a>
                </div>
            </nav>
        </div>
        
    </header>
