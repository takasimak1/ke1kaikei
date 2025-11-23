<?php
session_start();
$id = $_GET['id'] ?? '';

if (!empty($id) && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

// カートページへ戻る
header("Location: cart_view.php");
exit();
?>