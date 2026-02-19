<?php
session_start();
include 'config.php';
if (!isset($_SESSION['admin_id'])) {
    header("Location: login_admin.php");
    exit;
}

$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);

$limit = 15; // จำนวนสินค้าต่อหน้า
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$sql = "SELECT category_id, category_name FROM category";
$categories = $conn->query($sql);

$sort_option = isset($_GET['sort']) && in_array($_GET['sort'], ['asc', 'desc']) 
    ? $_GET['sort'] 
    : 'asc'; // เริ่มต้นจากน้อยไปมาก

//ดึงข้อมูลมาแสดง product
$quary = mysqli_query($conn, "SELECT p.*,c.category_name 
    FROM product p 
    JOIN category c on p.category_id = c.category_id
    ORDER BY p.product_id ". strtoupper($sort_option) . "
    LIMIT $limit OFFSET $offset");
$products = $conn->query($query);

// จำนวนรวมสินค้าทั้งหมด
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM product");
$total_row = mysqli_fetch_assoc($total_query);
$totalProducts = $total_row['total'];

// จำนวนหน้าทั้งหมด
$totalPages = ceil($totalProducts / $limit);
$rows = mysqli_num_rows($quary);


//var product
$result = [
    'product_id' => '',
    'product_name' => '',
    'category_id' => 'id=0',
    'product_price' => '',
    'product_stock' => '',
    'product_image' => '',
    'product_detail' => '',
];

// edit
if (!empty($_GET['id'])) {
    $quary_product = mysqli_query($conn, "SELECT p.*,c.category_name FROM product p JOIN category c on p.category_id = c.category_id WHERE product_id = '{$_GET['id']}'");
    $row_product = mysqli_num_rows($quary_product);


    if ($row_product == 0) {
        header('location:' . $base_url . 'insert_product.php');
    }
    $result = mysqli_fetch_assoc($quary_product);

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสินค้า | Sugar Cloud</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,100;0,200;0,300;0,400;1,100;1,200;1,300;1,400&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="../Picture/logo-title.png">
    <link rel="stylesheet" href="index.css">    
    <link href="<?php echo $base_url; ?>Test/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>Test/assets/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>Test/assets/fontawesome/css/brands.min.css" rel="stylesheet">
    <link href="<?php echo $base_url; ?>Test/assets/fontawesome/css/solid.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <style>
        body {
            background-color: #eeb175ff;
            /* ☁️ พื้นหลังโทนน้ำตาลนม */
            font-family: "Prompt", sans-serif;
            color: #4b3726;
            margin: 0;
        }

        /* ---------- Container ---------- */
        .container {
            background-color: #faefcf;
            /* สีครีมอบอุ่น */
            border-radius: 20px;
            padding: 40px;
            max-width: 1100px;
            margin: 40px auto;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid #e2d7c8;
        }

        /* ---------- Header ---------- */
        h2 {
            font-weight: 700;
            color: #5a3e28;
            border-left: 6px solid #de5323;
            padding-left: 12px;
            margin-bottom: 25px;
        }

        /* ---------- กล่องฟอร์มเพิ่มสินค้า ---------- */
        form {
            background-color: #f7f5ef;
            /* ครีมอมเทา */
            border: 1px solid #d8cfc1;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            color: #5a3e28;
            font-weight: 500;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border: 1px solid #d3c8b6;
            background-color: #fffdf9;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #de5323;
            box-shadow: 0 0 5px rgba(222, 83, 35, 0.3);
        }

        /* ---------- ปุ่ม ---------- */
        .btn-primary {
            background-color: #f6b623;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #e8a913;
        }

        .btn-danger {
            background-color: #e62a1a;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 500;
        }

        .btn-danger:hover {
            background-color: #c51e0f;
        }

        /* ---------- ตารางสินค้า ---------- */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        thead {
            background-color: #3c2e1c;
        }

        th {
            text-align: center;
            padding: 12px;
            font-weight: 600;
            color: #ffffff;
            font-size: 15px;
            background-color: #3c2e1c;
        }

        tbody td {
            text-align: center;
            padding: 10px;
            border-bottom: 1px solid #eee2d7;
            background-color: #fffdf9;
        }

        /* ---------- ปุ่มในตาราง ---------- */
        .btn-outline-dark {
            border: none;
            background-color: #f6b623;
            color: #fff;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .btn-outline-dark:hover {
            background-color: #de5323;
        }

        .btn-outline-danger {
            border: none;
            background-color: #e62a1a;
            color: #fff;
            padding: 5px 10px;
            border-radius: 8px;
        }

        .btn-outline-danger:hover {
            background-color: #c51e0f;
        }

        /* ---------- ภาพสินค้า ---------- */
        table img {
            height: 140px;
            width: 200px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }

        /* ---------- ปุ่มเพิ่ม / ยกเลิก ---------- */
        button,
        a.btn {
            cursor: pointer;
            transition: 0.2s;
        }

        /* ---------- ปุ่มล่าง ---------- */
        .btn-secondary {
            border: none;
            background-color: #d8d3c8;
            color: #4b3d2e;
            padding: 8px 20px;
            border-radius: 10px;
        }

        .btn-secondary:hover {
            background-color: #c5bfb3;
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            table {
                font-size: 13px;
            }
        }

        /* ---------- ฟอร์มพับได้ ---------- */
        .toggle-header {
            background-color: #f1eae3;
            border: 2px solid #3c2e1c;
            border-radius: 12px;
            padding: 10px 15px;
            transition: background 0.2s;
        }

        .toggle-header:hover {
            background-color: #f8f2ec;
        }

        .collapsible-form {
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: all 0.55s ease-in-out;
        }

        .collapsible-form.active {
            max-height: 2000px;
            /* พอให้ฟอร์มกางเต็ม */
            opacity: 1;
        }

        /* ลายสลับแถว */
        tbody tr:nth-child(odd) td {
            background-color: #ffffff;
        }

        tbody tr:nth-child(even) td {
            background-color: #975F441A;;
        }

        /* hover highlight ทั้งแถว */
        tbody tr:hover td {
            background-color: #FFF2CC !important;
            /* !important บังคับ override */
            transition: background-color 0.3s ease;
        }
    </style>
</head>


<script>
    /* ---------- ฟังก์ชันพับฟอร์ม ---------- */
    function toggleForm(forceOpen = false) {
        const form = document.getElementById("productForm");
        const icon = document.getElementById("toggleIcon");

        // ถ้ามี forceOpen = true → บังคับให้เปิด
        if (forceOpen) {
            form.classList.add("active");
            icon.classList.remove("fa-chevron-down");
            icon.classList.add("fa-chevron-up");
            return;
        }

        // toggle ปกติ
        form.classList.toggle("active");
        if (form.classList.contains("active")) {
            icon.classList.remove("fa-chevron-down");
            icon.classList.add("fa-chevron-up");
        } else {
            icon.classList.remove("fa-chevron-up");
            icon.classList.add("fa-chevron-down");
        }
    }

    // 🟢 ถ้ามีค่า $_GET['id'] (อยู่ในโหมดแก้ไข) → เปิดฟอร์มโดยอัตโนมัติ
    <?php if (!empty($_GET['id'])): ?>
        window.addEventListener('DOMContentLoaded', () => {
            toggleForm(true);
        });
    <?php endif; ?>
</script>

<body class="bg-[#fdf8e8] min-h-screen">

    <?php include "menu.php"; ?>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <?php echo $_SESSION['message']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <div class="container" style="margin-top: 30px;">
        <div class="col-md-12 col-sm-12">
            <!-- หัวกล่องพับ -->
            <div class="toggle-header d-flex justify-content-between align-items-center mb-3" onclick="toggleForm()"
                style="cursor:pointer;">
                <h5 class="m-0 fw-bold text-dark">➕ เพิ่มรายการสินค้า</h5>
                <i id="toggleIcon" class="fa-solid fa-chevron-down"></i>
            </div>

            <!-- ฟอร์มที่พับได้ -->
            <div id="productForm" class="collapsible-form">
                <form action="<?php echo $base_url; ?>Admin/product-form.php" method="post" enctype="multipart/form-data">
                    <div id="" class="row g-3 mb-3">
                        <div class="col-sm-1">
                            <label class="form-label">ID</label>
                            <input type="" name="product_id" class="form-control"
                                value="<?php echo $result['product_id']; ?>">
                        </div>
                        <div class="col-sm-5">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control"
                                value="<?php echo $result['product_name']; ?>">
                        </div>
                        <div class="col-sm-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select" required>
                                <option value="<?php echo $result['category_id']; ?>">-- เลือกหมวดหมู่ --</option>
                                <?php
                                if ($categories->num_rows > 0) {
                                    while ($row = $categories->fetch_assoc()) {
                                        $selected = ($row['category_id'] == $result['category_id']) ? "selected" : "";
                                        echo "<option value='" . $row['category_id'] . "' $selected>" . $row['category_name'] . "</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-sm-2">
                            <label class="form-label">Price<i class="fa-solid fa-dollar-sign"></i></label>
                            <input type="text" name="product_price" class="form-control"
                                value="<?php echo $result['product_price']; ?>">
                        </div>
                        <div class="col-sm-1">
                            <label class="form-label">Stock</label>
                            <input type="text" name="product_stock" class="form-control"
                                value="<?php echo $result['product_stock']; ?>">
                        </div>
                        <div class="col-sm-6">
                            <?php if (!empty($result['product_image'])): ?>
                                <img src="<?php echo $base_url; ?>uploadimg/<?php echo $result['product_image'] ?>"
                                    width="100" alt="product_image">
                            <?php endif; ?>

                            <label for="formFile" class="form-label">Image <i class="fa-solid fa-image"></i></label>
                            <input type="file" name="product_image" class="form-control" accept="image/png, image/jpeg">
                        </div>

                        <div class="col-sm-12">
                            <label class="form-label">Detail <i class="fa-solid fa-circle-info"></i></label>
                            <textarea name="product_detail" class="form-control" rows="3"
                                maxlength="255"><?php echo $result['product_detail']; ?></textarea>
                        </div>
                    </div>

                    <?php if (empty($result['product_id'])): ?>
                        <button class="btn btn-primary" type="submit">Save</button>
                    <?php else: ?>
                        <button class="btn btn-primary" type="submit">Update</button>
                    <?php endif; ?>
                    <a role="button" class="btn btn-secondary"
                        href="<?php echo $base_url; ?>Admin/insert_product.php">ยกเลิก</a>
                    <hr class="my-4">
                </form>
            </div>
        </div>
                       
<label for="sort" class="me-2 fw-bold">เรียงตาม:</label>
<select 
    id="sort" 
    class="form-select d-inline-block w-auto mb-[16px]" 
    onchange="sortProducts(this.value)"
>
    <option value="asc" <?php if ($sort_option == 'asc') echo 'selected'; ?>>รหัสสินค้าต่ำ → สูง</option>
    <option value="desc" <?php if ($sort_option == 'desc') echo 'selected'; ?>>รหัสสินค้าสูง → ต่ำ</option>
</select>
                        

        <!-- เริ่ม tableeee -->
        <div class="w-full">
            <div class="overflow-x-auto bg-white rounded-lg shadow-md border border-[#975F44]/40">
                <table class="inline-block min-w-full shadow-lg rounded-lg overflow-hidden">
                    <thead class="bg-gray-700 text-white">
                        <tr>
                            <th class="px-4 py-3 text-center uppercase tracking-wider w-[7%]">ID</th>
                            <th class="px-4 py-3 text-start uppercase tracking-wider w-[15%]">Image</th>
                            <th class="px-2 py-3 text-start uppercase tracking-wider w-[20%]">product name</th>
                            <th class="px-4 py-3 text-center uppercase tracking-wider w-[10%]">category</th>
                            <th class="px-4 py-3 text-center uppercase tracking-wider w-[5%]">price</th>
                            <th class="px-4 py-3 text-center uppercase tracking-wider w-[7%]">Stock</th>
                            <th class="px-4 py-3 text-center uppercase tracking-wider w-[20%]">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($rows > 0): ?>
                            <?php while ($product = mysqli_fetch_assoc($quary)): ?>
                                <tr>
                                    <td class="px-4 py-3 text-center"><?php echo $product['product_id'] ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <?php if (!empty($product['product_image'])): ?>
                                            <img class="rounded-[5px]"
                                                src="<?php echo $base_url; ?>uploadimg/<?php echo $product['product_image'] ?>"
                                                width="150" alt="product_image">
                                        <?php else: ?>
                                            <img class="rounded-[5px]" src="<?php echo $base_url; ?>Test/assets/images/no_images.jpg"
                                                width="150" alt="product_image">
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-start px-2 py-3 text-[18px]">
                                        <?php echo $product['product_name'] ?>
                                        <div class="mt-1">
                                            <small
                                                class="text-[14px] text-gray-500"><?php echo nl2br($product['product_detail']) ?></small>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center"><?php echo $product['category_name']; ?></td>
                                    <td class="px-4 py-3 text-center font-medium text-green-600">
                                        <?php echo number_format($product['product_price']) ?>
                                    </td>
                                    <td class="px-4 py-3 text-center font-medium"><?php echo $product['product_stock'] ?></td>
                                    <td class="text-center">
                                        <a role="button"
                                            href="<?php echo $base_url; ?>Admin/insert_product.php?id=<?php echo $product['product_id']; ?>"
                                            class="btn btn-outline-dark">
                                            <i class="fa-solid fa-pen-to-square"></i>แก้ไข
                                        </a>
                                        <a onclick="return confirm('แน่ใจที่จะ ลบ ข้อมูลไหม')" role="button"
                                            href="<?php echo $base_url; ?>Admin/product-delete.php?id=<?php echo $product['product_id']; ?>"
                                            class="btn btn-outline-danger">
                                            <i class="fa-solid fa-trash"></i>ลบ
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>

                            <tr>
                                <td colspan="6">
                                    <h4 class="text-center text-danger">ไม่มีรายการสินค้า</h4>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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
        </div>

    </div>

    <script>
function sortProducts(value) {
    // สร้าง URL ใหม่โดยใช้ค่าที่เลือก
    const params = new URLSearchParams(window.location.search);
    params.set('sort', value);
    params.set('page', 1); // รีเซ็ตหน้ากลับเป็นหน้า 1
    window.location.search = params.toString(); // โหลดหน้าใหม่พร้อม query string
}
</script>
</body>

</html>