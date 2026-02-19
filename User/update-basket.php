<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$id = intval($_POST['id'] ?? 0);
$qty = intval($_POST['qty'] ?? 1);

if ($id > 0) {
    if ($qty > 0) {
        $_SESSION['cart'][$id] = $qty; // update จำนวนใหม่
    } else {
        unset($_SESSION['cart'][$id]); // ถ้า qty = 0 ลบออก
    }
    echo "success";
} else {
    echo "error";
}