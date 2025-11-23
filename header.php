<?php
//session_start(); // セッション開始

// カート内の商品数を取得
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// ログイン中のアカウント名取得（未ログインなら "ゲスト"）
$accountName = isset($_SESSION['user']) ? $_SESSION['user'] : "ゲスト";
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品管理システム</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
</head>
<body>
    <header class="bg-primary text-white py-2">
        <div class="container d-flex justify-content-between align-items-center">
            <h2 class="mb-0">
                <a href="top.php" class="text-white text-decoration-none">Kaikei 会計 Accounting</a>
            </h1>
            <div class="d-flex align-items-center">
                <!-- ログインアカウントボタン -->
                <a href="account.php" class="btn btn-light me-2">
                    👤 <?= htmlspecialchars($accountName) ?>
                </a>
                <!-- カートボタン 
                <a href="cart_view.php" class="btn btn-light">
                    🛒 カート <span class="badge bg-danger"><?= $cartCount ?></span>
                </a>
                -->
            </div>
        </div>
    </header>

    <div class="container mt-3">