<?php
session_start();
include 'config.php';

$conn = new mysqli($hostname_surachet, $username_surachet, $password_surachet, $database_surachet);
$sql = "SELECT category_id, category_name FROM category";
$categories = $conn->query($sql);

//ดึงข้อมูล product
$quary = mysqli_query($conn,"SELECT p.*,c.category_name FROM product p JOIN category c on p.category_id = c.category_id");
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
if(!empty($_GET['id'])){
    $quary_product = mysqli_query($conn,"SELECT p.*,c.category_name FROM product p JOIN category c on p.category_id = c.category_id WHERE product_id = '{$_GET['id']}'"); 
    $row_product = mysqli_num_rows($quary_product);
    

if($row_product == 0){
    header('location:'. $base_url . 'index.php');
}
    $result = mysqli_fetch_assoc($quary_product);
    var_dump($result);
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Product</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:ital,wght@0,100;0,200;0,300;0,400;1,100;1,200;1,300;1,400&display=swap" rel="stylesheet">
    <link href="<?php echo $base_url;?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo $base_url;?>assets/fontawesome/css/fontawesome.min.css" rel="stylesheet">
    <link href="<?php echo $base_url;?>assets/fontawesome/css/brands.min.css" rel="stylesheet">
    <link href="<?php echo $base_url;?>assets/fontawesome/css/solid.min.css" rel="stylesheet">
    
    <style>
        body {
            margin: 0;
            font-family: "Prompt", sans-serif;
         font-weight: 400;
         font-style: normal;
         
        }

        .product-table img {
            width: 60px;
            border-radius: 8px;
        }
        .btn-create {
            background-color: #0d6efd;
            color: white;
        }
        .btn-create:hover {
            background-color: #0b5ed7;
        }
        .table td, .table th {
            vertical-align: middle;
        }

    </style>
</head>
<body class="bg-body-tertiary">


        <?php include "include/menu.php"; ?>

        <?php if(!empty($_SESSION['message'])): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['message']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
            <?php unset($_SESSION['message']); ?>
<?php endif; ?>
    <div class="container" style="margin-top: 30px;">
        <div class="row g-5">
            <div class="col-md-8 col-sm-12">
                <form action="<?php echo $base_url; ?>/product-form.php" method="post" enctype="multipart/form-data">
                    <div id="" class="row g-3 mb-3">
                            <div class="col-sm-1">
                            <label class="form-label">ID</label>
                            <input type="" name="product_id" class="form-control" value="<?php echo $result['product_id']; ?>">
                        </div>    
                        <div class="col-sm-5">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" value="<?php echo $result['product_name']; ?>">
                        </div>
                        <div class="col-sm-3">
                            <label class="form-label">categoty</label>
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
                            <input type="text" name="product_price" class="form-control" value="<?php echo $result['product_price']; ?>">
                        </div>
                        <div class="col-sm-1">
                            <label class="form-label">Stock</label>
                            <input type="text" name="product_stock" class="form-control" value="<?php echo $result['product_stock']; ?>">
                        </div>
                        <div class="col-sm-6">
                            <?php if(!empty($result['product_image'])): ?>
                                <img src="<?php echo $base_url; ?>upload_image/<?php echo $result['product_image']?>" width="100" alt="product_image">
                            <?php endif; ?>

                            <label for="formFile" class="form-label">Image <i class="fa-solid fa-image"></i></label>
                            
                            <input type="file" name="product_image" class="form-control" accept="image/png, image/jpeg">
                        </div>

                        <div class="col-sm-12">
                            <label class="form-label">Detail <i class="fa-solid fa-circle-info"></i></label>
                            <textarea name="product_detail" class="form-control" rows="3"><?php echo $result['product_detail']; ?></textarea>
                        </div>
                    </div>
                    <?php if(empty($result['product_id'])): ?>
                        <button class="btn btn-primary" type="submit">Save</button>
                     <?php else: ?>
                        <button class="btn btn-primary" type="submit">Update</button>
                     <?php endif; ?>
                  <a role="button" class="btn btn-secondary" href="<?php echo $base_url; ?>index.php" onclick="">ยกเลิก</a>
                    <hr class = "my-4">
                    </form>
                    
            </div>
        </div>

        <!-- เริ่ม tableeee -->
        <div class="row">
            <div class="col-12">
                <table class = "table table-bordered border-info">
                    <thead>
                        <tr>
                            <th style="width: 50px;">ID</th>
                            <th style="width: 100px;">Image</th>
                            <th>product name</th>
                            <th style="width: 150px;">category</th>
                            <th style="width: 100px;">price</th>
                            <th style="width: 100px;">Stock</th>
                            <th style="width: 150px;">Action</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php if($rows > 0): ?>
                            <?php while($product = mysqli_fetch_assoc($quary)): ?>
                                <tr>
                                    <td><?php echo $product['product_id'] ?></td> <!-- แสดง product_ID -->
                                    <td>
                                        <?php   if(!empty($product['product_image'])):    ?>
                                                <img src="<?php echo $base_url; ?>upload_image/<?php echo $product['product_image']?>" width="100" alt="product_image">
                                            <?php   else:    ?>
                                                <img src="<?php echo $base_url; ?>assets/images/no_images.jpg" width="100" alt="product_image">
                                            <?php   endif;   ?>
                                    </td>
                                        <td> <?php echo $product['product_name'] ?> 
                                            <div>
                                                <small class = "text-muted"> <?php echo nl2br($product['product_detail']) ?></small>
                                            </div>
                                        </td>
                                    <td><?php echo $product['category_name']; ?></td>
                                    <td><?php echo number_format($product['product_price']) ?></td>
                                    <td><?php echo $product['product_stock'] ?></td>
                                    <td>
                                            <!-- BUTTONNN -->
                                             
                                        <a role="button" href="<?php echo $base_url; ?>index.php?id=<?php echo $product['product_id']; ?> " class="btn btn-outline-dark"><i class="fa-solid fa-pen-to-square"></i>แก้ไข</a>
                                        <a onclick="return confirm('แน่ใจที่จะ ลบ ข้อมูลไหม')" role="button" href="<?php echo $base_url; ?>product-delete.php?id=<?php echo $product['product_id']; ?>" class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i>ลบ</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            
                            <tr>
                                <td colspan="6"><h4 class ="text-center text-danger">ไม่มีรายการสินค้า</h4></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


<script src="<?php echo $base_url;?>assets/js/bootstrap.min.js" ></script>
<script src="https://cdn.tailwindcss.com"></script>
</body>
</html>