<?php
/**
 * File: header.php
 * 共通ヘッダー：ナビゲーションとユーザー情報の表示
 */
$accountName = isset($_SESSION['user']) ? $_SESSION['user'] : "ゲスト";
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>草の根VAN21会計</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css?v=<?= time(); ?>">
    <style>
        /* 濃緑のカスタム背景 */
        .bg-dark-green {
            background-color: #004d40 !important; /* 好みの濃さに合わせて変更してください */
        }
        .navbar-nav .nav-link {
            font-weight: 500;
            padding-left: 1rem;
            padding-right: 1rem;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.4rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark-green shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="top.php">
                <i class="bi bi-calculator-fill me-2"></i>草の根VAN21会計
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="top.php"><i class="bi bi-house-door"></i> ホーム</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="income_entry.php"><i class="bi bi-plus-circle"></i> 収入登録</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="expense_entry.php"><i class="bi bi-dash-circle"></i> 支出登録</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="account_list.php"><i class="bi bi-list-ul"></i> 履歴一覧</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="monthly_report.php"><i class="bi bi-pie-chart"></i> 月次集計</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <span class="navbar-text text-white me-3 d-none d-lg-inline">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($accountName) ?>
                    </span>
                    <a href="logout.php" class="btn btn-outline-light btn-sm">ログアウト</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">