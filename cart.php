<?php
session_start();

// POSTデータを受け取る
$product_id = $_POST['product_id'] ?? '';
$product_name = $_POST['product_name'] ?? '';
$price = $_POST['price'] ?? '';

if ($product_id && $product_name && $price) {
    // カートが未作成なら作成
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // カートに商品を追加
    $_SESSION['cart'][$product_id] = [
        'id' => $product_id,
        'name' => $product_name,
        'price' => $price,
        'quantity' => ($_SESSION['cart'][$product_id]['quantity'] ?? 0) + 1
    ];
}

// カートページへリダイレクト
header("Location: cart_view.php");
exit();