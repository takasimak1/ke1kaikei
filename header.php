<?php
/**
 * header.php
 * 原価管理システム共通ヘッダー
 */
$accountName = $_SESSION['user'] ?? 'ゲスト';

// 現在のページを判定してナビをアクティブ表示
$current = basename($_SERVER['PHP_SELF']);
function isActive(string $pages): string {
    global $current;
    foreach (explode(',', $pages) as $p) {
        if (trim($p) === $current) return 'active';
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>原価管理システム｜はつらつ生活</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand { font-weight: 700; font-size: 1.2rem; letter-spacing: .02em; }
        .navbar-nav .nav-link { font-weight: 500; padding-left: .9rem; padding-right: .9rem; }
        .navbar-nav .nav-link:hover, .navbar-nav .nav-link.active { opacity: .85; }
        .bg-site { background-color: #1b3a4b !important; }
        body { background: #f4f6f9; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-site shadow-sm">
    <div class="container-fluid px-4">

        <a class="navbar-brand" href="top.php">
            <i class="bi bi-graph-up-arrow me-1"></i>原価管理
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav me-auto">

                <!-- ホーム -->
                <li class="nav-item">
                    <a class="nav-link <?= isActive('top.php') ?>" href="top.php">
                        <i class="bi bi-house-door"></i> ホーム
                    </a>
                </li>

                <!-- 商品 -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= isActive('products_list.php,product_detail.php,product_form.php') ?>"
                       href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-box"></i> 商品
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="products_list.php">
                            <i class="bi bi-list-ul me-1"></i>商品一覧</a></li>
                        <li><a class="dropdown-item" href="product_form.php">
                            <i class="bi bi-plus-circle me-1"></i>商品登録</a></li>
                    </ul>
                </li>

                <!-- 原材料 -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= isActive('materials_list.php,material_create.php,material_edit.php') ?>"
                       href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-bezier"></i> 原材料
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="materials_list.php">
                            <i class="bi bi-list-ul me-1"></i>原材料一覧</a></li>
                        <li><a class="dropdown-item" href="material_create.php">
                            <i class="bi bi-plus-circle me-1"></i>原材料登録</a></li>
                    </ul>
                </li>

                <!-- 包装資材 -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= isActive('packaging_list.php,packaging_create.php,packaging_edit.php') ?>"
                       href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-box-seam"></i> 包装資材
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="packaging_list.php">
                            <i class="bi bi-list-ul me-1"></i>包装資材一覧</a></li>
                        <li><a class="dropdown-item" href="packaging_create.php">
                            <i class="bi bi-plus-circle me-1"></i>包装資材登録</a></li>
                    </ul>
                </li>

            </ul>

            <!-- 右側：ユーザー名 + ログアウト -->
            <div class="d-flex align-items-center gap-3">
                <span class="navbar-text text-white-50 d-none d-lg-inline small">
                    <i class="bi bi-person-circle"></i>
                    <?= htmlspecialchars($accountName) ?>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> ログアウト
                </a>
            </div>

        </div>
    </div>
</nav>

<div class="container-fluid px-4 mt-4">
