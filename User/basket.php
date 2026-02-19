<?php
session_start();
include 'config.php';

// เชื่อมต่อ DB
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ✅ API: update basket (แบบ AJAX)
if (isset($_POST['action']) && $_POST['action'] === "update_qty") {
    $id = (int)$_POST['id'];
    $qty = (int)$_POST['qty'];

    if ($qty > 0) {
        $_SESSION['cart'][$id] = $qty;
    } else {
        unset($_SESSION['cart'][$id]);
    }

    // คำนวณใหม่
    $response = ["status" => "ok", "id" => $id, "qty" => $qty, "total" => 0];
    if (!empty($_SESSION['cart'])) {
        $ids = implode(",", array_keys($_SESSION['cart']));
        $sql = "SELECT * FROM product WHERE product_id IN ($ids)";
        $result = $conn->query($sql);
        $total = 0;
        while ($row = $result->fetch_assoc()) {
            $total += $row['product_price'] * $_SESSION['cart'][$row['product_id']];
        }
        $response['total'] = $total;
    }
    echo json_encode($response);
    exit;
}

// ลบสินค้า
if (isset($_POST['action']) && $_POST['action'] === "remove_item") {
    $id = (int)$_POST['id'];

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    // คำนวณยอดรวมใหม่
    $response = ["status" => "ok", "id" => $id, "total" => 0];
    if (!empty($_SESSION['cart'])) {
        $ids = implode(",", array_keys($_SESSION['cart']));
        $sql = "SELECT * FROM product WHERE product_id IN ($ids)";
        $result = $conn->query($sql);
        $total = 0;
        while ($row = $result->fetch_assoc()) {
            $total += $row['product_price'] * $_SESSION['cart'][$row['product_id']];
        }
        $response['total'] = $total;
    }

    echo json_encode($response);
    exit;
}

// ล้างตระกร้า
if (isset($_POST['action']) && $_POST['action'] === "clear_cart") {
    unset($_SESSION['cart']);
    echo json_encode(["status" => "ok", "total" => 0]);
    exit;
}

// ✅ ดึงข้อมูลจากตะกร้า
$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $ids = implode(",", array_keys($_SESSION['cart']));
    $sql = "SELECT * FROM product WHERE product_id IN ($ids)";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $qty = $_SESSION['cart'][$row['product_id']];
        $row['qty'] = $qty;


        $row['sum'] = $row['product_price'] * $qty;
        $cart_items[] = $row;
        $total += $row['sum'];
    }
}
$shipping = 0.00; 
$net_total = $total + $shipping;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sugar Bakery</title>
    <link rel="icon" type="image/png" href="Picture/logo-title.png">
    <link rel="stylesheet" href="index.css"> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <?php include "navber.php"; ?>

    <section class="bg-[#fdf8e8]">
        <div class="container mx-auto px-4 md:px-8 py-12  ">
    
            <h1 class="text-[40px]  text-[#85482a] mb-8 text-center">ตะกร้าสินค้า</h1>

            <div class="flex flex-col lg:flex-row gap-8">
            
                <div class="lg:w-2/3">
                    <div class="p-4 md:p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="hidden md:table-header-group">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider w-1/2">สินค้า</th>
                                        <th class="px-3 py-3 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider">ราคา/ชิ้น</th>
                                        <th class="px-3 py-3 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider text-center">จำนวน</th>
                                        <th class="px-3 py-3 text-left text-sm font-semibold text-gray-500 uppercase tracking-wider">ราคารวม</th>
                                        <th class="px-3 py-3 w-10"></th> 
                                    </tr>
                                </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <!-- สินค้าที่ 1 -->
       <?php if (!empty($cart_items)): ?>
    <?php foreach ($cart_items as $item): ?>
        <tr data-id="<?php echo $item['product_id']; ?>">
            <td class="px-3 py-4 flex items-center">
                <img src="<?php echo $base_url; ?>uploadimg/<?php echo $item['product_image']?>" 
                     class="w-[130px] h-[130px] rounded-t-[5px] transition-transform duration-500 ease-in-out hover:scale-105 mr-[20px]">
                <div>
                    <div class="text-base font-medium text-gray-900">
                        <?php echo $item['product_name']; ?>
                    </div>
                    <div class="text-sm text-gray-500">
                        <?php echo htmlspecialchars($item['product_detail']); ?>
                    </div>
                </div>
            </td>
            <td class="px-3 py-4 text-base text-gray-800 price-per-item">
                ฿<?php echo number_format($item['product_price'], 2); ?>
            </td>
            <td class="p-3 text-center">
                <div class=" items-center space-x-1 quantity-control">
                    <button class="text-gray-500 hover:text-gray-700 minus-btn">-</button>
                    <input type="number" class="w-14 text-center border rounded qty-input"
                        value="<?php echo $item['qty']; ?>" min="1">
                    <button class="text-gray-500 hover:text-gray-700 plus-btn">+</button>
                </div>
            </td>
            <td class="px-3 py-4 text-base text-gray-800 item-total">
                ฿<?php echo number_format($item['sum'], 2); ?>
            </td>
            <td class="px-3 py-4 text-right text-sm font-medium">
                <button class="text-red-500 hover:text-red-700" title="ลบสินค้า">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="text-center py-6 text-gray-500">
            ยังไม่มีสินค้าในตะกร้า <br><br>
            <a href="index.php" 
               class="inline-block px-6 py-2 bg-[#f17e4c] text-white rounded-md hover:bg-[#de5323] transition">
                🛒 เลือกซื้อสินค้าต่อ
            </a>
        </td>
    </tr>
<?php endif; ?>
        
        </tbody>
             </table>
                        </div>
                    
                        <div class="flex justify-end mt-4 text-sm text-gray-500">
                            <button id="clear-cart" class="flex items-center hover:text-red-600 transition duration-150">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                ลบสินค้าในตระกร้าทั้งหมด
                            </button>
                        </div>
                    </div>
                </div>
            
                    <div class="lg:w-1/3">
                        <?php if (!empty($cart_items)): ?>
                            <!-- ✅ ถ้ามีสินค้า -->
                            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-md">
                                <h3 class="text-xl font-bold text-gray-800 mb-4">ยอดรวมการสั่งซื้อ</h3>
                                
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-base text-gray-600">ยอดรวมสินค้า</span>
                                    <span id="cart-total" class="text-base font-medium text-gray-800">
                                        ฿<?php echo number_format($total, 2); ?>
                                    </span>
                                </div>
                                
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-base text-gray-600">ค่าจัดส่ง</span>
                                    <span id="shipping-fee" class="text-base font-medium text-gray-800">฿0.00</span>
                                </div>

                                <div class="flex justify-between items-center pt-2">
                                    <span class="text-lg font-bold text-gray-800">ยอดรวมสุทธิ</span>
                                    <span id="net-total" class="text-xl font-bold text-[#f17e4c]">
                                        ฿<?php echo number_format($net_total, 2); ?>
                                    </span>
                                </div>

                                <div class="flex flex-col space-y-3 mt-6">
                                    <a href="checkout.php" class="px-6 py-3 bg-[#f17e4c] text-white font-bold rounded-md hover:bg-[#de5323] transition duration-200 text-center">
                                        สั่งซื้อสินค้า
                                    </a>
                                    <a href="index.php" class="px-6 py-3 border border-[#f17e4c] text-[#f17e4c] font-bold rounded-md hover:bg-[#fff7f0] transition duration-200 text-center">
                                        สั่งซื้อต่อ
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- ❌ ถ้าไม่มีสินค้า -->
                            <div class="p-6 bg-white border border-gray-200 rounded-lg shadow-md text-center">
                                <p class="text-gray-500 mb-4">🛒 ไม่มีสินค้าในตะกร้า</p>
                                <a href="index.php" class="px-6 py-3 bg-[#f17e4c] text-white font-bold rounded-md hover:bg-[#de5323] transition duration-200">
                                    เลือกซื้อสินค้าต่อ
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>

            </div>
        </div>
    </section>
   

    <!-- footer -->
          <?php include "footer.php"; ?>                  

    <!-- navbar ขึ้น -->
    <script src="index.js"></script>
    <script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("tr[data-id]").forEach(row => {
        const id = row.dataset.id;
        const minusBtn = row.querySelector(".minus-btn");
        const plusBtn = row.querySelector(".plus-btn");
        const qtyInput = row.querySelector(".qty-input");
        const itemTotal = row.querySelector(".item-total");
        const deleteBtn = row.querySelector("button.text-red-500");

        // ✅ ปุ่มลบสินค้า

if (deleteBtn) {
    deleteBtn.addEventListener("click", () => {
        Swal.fire({
            title: "ลบสินค้าออกจากตะกร้า?",
            text: "ขนมปังชิ้นนี้จะหายไปจากตะกร้าแล้วนะ 🍞",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d4a373",   // น้ำตาลอ่อน
            cancelButtonColor: "#b08968",    // น้ำตาลเข้ม
            background: "#fff8f0",           // ครีมอ่อน
            color: "#6c4e3d",                // น้ำตาลเข้มสำหรับตัวอักษร
            confirmButtonText: "ลบเลย 🧺",
            cancelButtonText: "ยกเลิก",
            customClass: {
                popup: 'rounded-3xl shadow-lg',
                title: 'text-lg font-semibold',
                confirmButton: 'rounded-full px-4 py-2',
                cancelButton: 'rounded-full px-4 py-2'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                fetch("basket.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `action=remove_item&id=${id}`
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === "ok") {
                        row.remove();

                        // อัปเดตยอดรวม
                        document.getElementById("cart-total").innerText = "฿" + data.total.toFixed(2);
                        const shipping = parseFloat(document.getElementById("shipping-fee").innerText.replace("฿", "").replace(/,/g, ""));
                        document.getElementById("net-total").innerText = "฿" + (data.total + shipping).toFixed(2);

                        // ถ้าไม่มีสินค้าแล้ว
                        if (document.querySelectorAll("tr[data-id]").length === 0) {
                            const tbody = document.querySelector("tbody");
                            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-gray-500">ยังไม่มีสินค้าในตะกร้า</td></tr>`;
                        }

                        // แจ้งเตือนน่ารักๆ หลังลบ
                        Swal.fire({
                            title: "ลบแล้ว 🥐",
                            text: "สินค้าถูกนำออกจากตะกร้าเรียบร้อย",
                            icon: "success",
                            confirmButtonColor: "#d4a373",
                            background: "#fff8f0",
                            color: "#6c4e3d",
                            customClass: {
                                popup: 'rounded-3xl shadow-lg',
                                confirmButton: 'rounded-full px-4 py-2'
                            }
                        });
                    }
                });
            }
        });
    });
}




        // ✅ ฟังก์ชันเพิ่มลด qty
        function updateQty(newQty) {
            if (newQty < 1) return;
            qtyInput.value = newQty;

            fetch("basket.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `action=update_qty&id=${id}&qty=${newQty}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "ok") {
                    const price = parseFloat(
                        row.querySelector("td:nth-child(2)").innerText.replace("฿", "").replace(/,/g, "")
                    );
                    itemTotal.innerText = "฿" + (price * newQty).toFixed(2);
                    document.getElementById("cart-total").innerText = "฿" + data.total.toFixed(2);

                    const shipping = parseFloat(document.getElementById("shipping-fee").innerText.replace("฿", "").replace(/,/g, ""));
                    document.getElementById("net-total").innerText = "฿" + (data.total + shipping).toFixed(2);
                }
            });
        }

        minusBtn.addEventListener("click", () => updateQty(parseInt(qtyInput.value) - 1));
        plusBtn.addEventListener("click", () => updateQty(parseInt(qtyInput.value) + 1));
        qtyInput.addEventListener("change", () => updateQty(parseInt(qtyInput.value)));
    });
});
// ✅ ลบสินค้าทั้งหมด
document.getElementById("clear-cart").addEventListener("click", function () {
    Swal.fire({
        title: "ลบสินค้าทั้งหมดออกจากตะกร้า?",
        text: "ขนมปังทุกชิ้นจะหายไปจากตะกร้าแล้วนะ 🍞",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d4a373",  // น้ำตาลอ่อน
        cancelButtonColor: "#b08968",   // น้ำตาลเข้ม
        background: "#fff8f0",          // ครีมอ่อน
        color: "#6c4e3d",               // ตัวอักษรน้ำตาลเข้ม
        confirmButtonText: "ลบเลย 🧺",
        cancelButtonText: "ยกเลิก",
        customClass: {
            popup: "rounded-3xl shadow-lg",
            title: "text-lg font-semibold",
            confirmButton: "rounded-full px-4 py-2",
            cancelButton: "rounded-full px-4 py-2"
        }
    }).then((result) => {
        if (result.isConfirmed) {
            fetch("basket.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "action=clear_cart"
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "ok") {
                    const tbody = document.querySelector("tbody");
                    tbody.innerHTML = `<tr><td colspan="5" class="text-center py-6 text-gray-500">ยังไม่มีสินค้าในตะกร้า</td></tr>`;
                    document.getElementById("cart-total").innerText = "฿0.00";

                    const shipping = parseFloat(document.getElementById("shipping-fee").innerText.replace("฿", "").replace(/,/g, ""));
                    document.getElementById("net-total").innerText = "฿" + shipping.toFixed(2);

                    Swal.fire({
                        title: "ตะกร้าว่างแล้ว 🥐",
                        text: "ลบสินค้าทั้งหมดออกเรียบร้อย",
                        icon: "success",
                        confirmButtonColor: "#d4a373",
                        background: "#fff8f0",
                        color: "#6c4e3d",
                        customClass: {
                            popup: "rounded-3xl shadow-lg",
                            confirmButton: "rounded-full px-4 py-2"
                        }
                    });
                }
            });
        }
    });
});
</script>

</body>
</html>