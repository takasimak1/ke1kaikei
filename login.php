<?php
/**
 * File: login.php
 * 原価管理システム ログイン
 */
use fmRESTor\fmRESTor;

session_start();

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

/* =========================
   FileMaker接続
========================= */
$fm = new fmRESTor(
    $host,
    $db,
    $layout_account,
    $api_master_user,
    $api_master_pass,
    ["allowInsecure" => true]
);

/* =========================
   入力取得
========================= */
$account  = $_POST['account'] ?? '';
$password = $_POST['password'] ?? '';
$guest    = $_POST['guest'] ?? '';

$error_message = '';

/* =========================
   ゲストログイン
========================= */
if ($guest === 'guest') {
    $_SESSION['user'] = 'ゲスト';
    $_SESSION['role'] = 'guest';
    header('Location: top.php');
    exit();
}

/* =========================
   ログイン処理
========================= */
if (!empty($account) && !empty($password)) {

    $query = [
        "query" => [[
            "account"  => $account,
            "password" => $password
        ]]
    ];

    $result = $fm->findRecords($query);

    if (!$fm->isError($result)) {

        $_SESSION['user'] = $account;
        $_SESSION['role'] = 'user';

        header('Location: top.php');
        exit();

    } else {
        $error_message = 'ログイン情報が正しくありません';
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4">
                        <i class="bi bi-box-seam"></i> 原価管理システム
                    </h3>

                    <?php if (!empty($error_message)) : ?>
                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error_message) ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">アカウント</label>
                            <input type="text" name="account" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">パスワード</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button class="btn btn-primary w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right"></i> ログイン
                        </button>

                    </form>

                    <div class="text-center">

                        <form method="post" class="d-inline">
                            <button type="submit" name="guest" value="guest" class="btn btn-outline-secondary">
                                👤 ゲスト閲覧
                            </button>
                        </form>

                        <div class="mt-3">
                            <a href="account.php" class="small text-decoration-none">
                                新規アカウント作成
                            </a>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<?php include 'footer.php'; ?>