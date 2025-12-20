<?php
/**
 * File: login.php
 * 会計システム BtoBtoC ログイン制御
 */
use fmRESTor\fmRESTor;

session_start();

// ライブラリと設定の読み込み
require_once __DIR__ . '/src/fmRESTor.php';
// config.php が存在しない場合のエラーを避けるため、一旦includeのままにします
@include 'config.php'; 
require_once 'fm_setting.php';

// -----------------------------------------------------
// 1. FileMaker Data API 接続 (マスター認証)
// -----------------------------------------------------
// $api_master_user などの新しい変数名を使用します
$fm = new fmRESTor(
    $host, 
    $db, 
    $layout_account, 
    $api_master_user, 
    $api_master_pass, 
    array("allowInsecure" => true)
);

// フォームからの入力受け取り
$account  = $_POST['account'] ?? '';
$password = $_POST['password'] ?? '';
$guest    = $_POST['guest'] ?? '';
$new      = $_POST['new'] ?? '';

// -----------------------------------------------------
// 2. 特殊ログイン処理 (新規・ゲスト)
// -----------------------------------------------------

// 新規登録ボタンが押された場合
if ($new === 'new') {
    header('Location: account.php?new=1');
    exit();
}

// ゲストログインボタンが押された場合
if ($guest === 'guest') {
    $_SESSION['user'] = 'ゲスト';
    $_SESSION['role'] = 'guest';
    header('Location: top.php');
    exit();
}

// -----------------------------------------------------
// 3. アカウントログイン認証処理
// -----------------------------------------------------
if (!empty($account) && !empty($password)) {
    
    // Data API を通じてユーザーレコードを照合
    $findRecords = [
        "query" => [[
            "account"  => $account,
            "password" => $password, // 将来的にはハッシュ化推奨
        ]]
    ];
    
    $result = $fm->findRecords($findRecords);

    // エラーがなく、かつレコードが存在する場合
    if (!$fm->isError($result)) {
        // セッションにユーザー情報を格納
        $_SESSION['user'] = $account;
        $_SESSION['role'] = 'user';
        
        // ログイン成功：メイン画面へ
        header('Location: top.php');
        exit();
    } else {
        // 認証失敗
        $error_message = 'アカウント名またはパスワードが間違っています。';
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5">
    <section class="py-5 bg-light text-center">
        <div class="container">
            <h2 class="mb-3">Kaikei Accounting System</h2>
            <p class="mb-4 text-muted">
                登録済みのアカウント情報でログインしてください。
            </p>

            <div class="login-box p-4 rounded shadow mx-auto" style="max-width: 480px; background: white;">
                <h3 class="text-primary mb-4">ログイン</h3>

                <?php if (!empty($error_message)) : ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>

                <form method="post" class="mt-3">
                    <div class="mb-3 text-start">
                        <label class="form-label">アカウント名</label>
                        <input type="text" class="form-control cute-input" name="account" required autocomplete="username">
                    </div>
                    <div class="mb-3 text-start">
                        <label class="form-label">パスワード</label>
                        <input type="password" class="form-control cute-input" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">ログイン</button>
                </form>

                <div class="mt-4 pt-3 border-top text-center">
                    <form method="post" class="d-inline">
                        <button type="submit" name="guest" value="guest" class="btn btn-outline-secondary">👤 ゲストとして閲覧</button>
                    </form>
                    <div class="mt-3">
                        <small class="text-muted">アカウントをお持ちでないですか？</small><br>
                        <a href="account.php?new=1" class="text-decoration-none">新規アカウント作成</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>