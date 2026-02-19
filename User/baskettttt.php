<?php
session_start();
include 'config.php';

// เชื่อมต่อ DB
$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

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
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Basket</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fdf8e8]">
<?php include "navber.php"; ?>

<section class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-center">🛒 ตะกร้าสินค้า</h1>

    <div class="bg-white p-6 rounded-lg shadow-md">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 text-left">สินค้า</th>
                    <th class="p-3">ราคา/ชิ้น</th>
                    <th class="p-3">จำนวน</th>
                    <th class="p-3">รวม</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cart_items)): ?>
                    <?php foreach ($cart_items as $item): ?>
                    <tr data-id="<?php echo $item['product_id']; ?>">
                        <td class="p-3 flex items-center gap-3">
                            <img src="upload_image/<?php echo $item['product_image']; ?>" class="w-16 h-16 object-cover rounded">
                            <span><?php echo $item['product_name']; ?></span>
                        </td>
                        <td class="p-3 text-center">฿<?php echo number_format($item['product_price'], 2); ?></td>
                        <td class="p-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <button class="px-2 py-1 bg-gray-200 rounded minus-btn">-</button>
                                <input type="number" class="w-14 text-center border rounded qty-input"
                                    value="<?php echo $item['qty']; ?>" min="1">
                                <button class="px-2 py-1 bg-gray-200 rounded plus-btn">+</button>
                            </div>
                        </td>
                        <td class="p-3 text-center item-total">฿<?php echo number_format($item['sum'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="p-6 text-center text-gray-500">ไม่มีสินค้าในตะกร้า</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="flex justify-between items-center mt-6 text-xl font-semibold">
            <span>รวมทั้งหมด:</span>
            <span id="cart-total">฿<?php echo number_format($total, 2); ?></span>
        </div>

        <div class="mt-6 text-right">
            <a href="checkout.php" class="px-6 py-3 bg-[#ff914d] text-white rounded-lg shadow hover:bg-[#ff7b29]">ชำระเงิน</a>
        </div>
    </div>
</section>

<script>
document.querySelectorAll(".cart-item, tr[data-id]").forEach(row => {
    const id = row.dataset.id;
    const minusBtn = row.querySelector(".minus-btn");
    const plusBtn = row.querySelector(".plus-btn");
    const qtyInput = row.querySelector(".qty-input");
    const itemTotal = row.querySelector(".item-total");

    function updateQty(newQty) {
        if (newQty < 1) return;
        qtyInput.value = newQty;

        fetch("basket.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: `action=update_qty&id=${id}&qty=${newQty}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === "ok") {
                // อัปเดต UI
                const price = parseFloat(row.querySelector("td:nth-child(2)").innerText.replace("฿","").replace(",",""));
                itemTotal.innerText = "฿" + (price * newQty).toFixed(2);
                document.getElementById("cart-total").innerText = "฿" + data.total.toFixed(2);
            }
        });
    }

    minusBtn.addEventListener("click", () => updateQty(parseInt(qtyInput.value) - 1));
    plusBtn.addEventListener("click", () => updateQty(parseInt(qtyInput.value) + 1));
    qtyInput.addEventListener("change", () => updateQty(parseInt(qtyInput.value)));
});
</script>

</body>
</html>
