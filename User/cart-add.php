<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

$response = ["success" => false, "cart_count" => 0];

if (isset($_POST['id'])) {
    $id  = intval($_POST['id']);
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

    $result = $conn->query("SELECT * FROM product WHERE product_id = $id");
    $product = $result->fetch_assoc();

    if ($product) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] += $qty;
        } else {
            $_SESSION['cart'][$id] = $qty;
        }

        $response["success"] = true;
        $response["cart_count"] = array_sum($_SESSION['cart']);
    }
}


echo json_encode($response);
exit;
?>