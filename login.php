<?php
// this.file login.php
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';
include 'fm_setting.php';

// FileMaker接続設定
$layout = 'account';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

// フォームからの入力受け取り
$account = $_POST['account'] ?? '';
$password = $_POST['password'] ?? '';
$guest = $_POST['guest'] ?? '';
$new = $_POST['new'] ?? '';

// 新規登録処理
if ($new === 'new') {
    header('Location: account.php?new=1');
    exit();
}

// ゲストログイン処理
if ($guest === 'guest') {
    $_SESSION['user'] = 'ゲスト';
    header('Location: top.php');
    exit();
}

// アカウントログイン処理
if (!empty($account) && !empty($password)) {
    $findRecords = [
        "query" => [[
            "account" => $account,
            "password" => $password,
        ]]
    ];
    $result = $fm->findRecords($findRecords);

    if (!$fm->isError($result)) {
        $_SESSION['user'] = $account;
        header('Location: top.php');
        exit();
    } else {
        $error_message = 'アカウント名またはパスワードが間違っています。';
    }
}
?>

<?php include 'header.php'; ?>

<div class="container mt-5">

<!-- 無料アカウント登録案内セクション 
<section class="py-5 bg-primary text-white text-center">
  <div class="container">
    <h2 class="mb-3">はじめての方へ：無料アカウント登録</h2>
    <p class="mb-4 fs-5">
      アカウントを作成して、<br class="d-none d-md-block">FileMaker Data APIのデモシステムを今すぐ体験してください！
    </p>

    <form method="post" action="">
      <button type="submit" name="new" value="new" class="btn btn-light btn-lg fw-bold btn-animated">
        📝 無料アカウントを作成する
      </button>
    </form>

    <p class="small mt-4">
      ※ゲストログインでは一部機能に制限があります。<br class="d-none d-md-block">
      すべての機能をお試しになるにはアカウント登録をおすすめします。
    </p>
  </div>
</section>
-->

<!-- ログインフォーム案内セクション -->
<section class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="mb-3"></h2>
    <p class="mb-4 text-muted">
      登録済みのアカウント情報でログインしてください。
    </p>

    <div class="login-box p-4 rounded shadow mx-auto" style="max-width: 480px;">
      <h3 class="text-primary mb-4">ログイン</h3>

      <?php if (!empty($error_message)) : ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
      <?php endif; ?>

      <form method="post" class="mt-3">
        <div class="mb-3">
          <label class="form-label">アカウント名</label>
          <input type="text" class="form-control cute-input" name="account" required>
        </div>
        <div class="mb-3">
          <label class="form-label">パスワード</label>
          <input type="password" class="form-control cute-input" name="password" required>
        </div>
        <button type="submit" class="btn btn-cute w-100">ログイン</button>
      </form>

      <div class="mt-4 text-center">
        <form method="post" class="d-inline">
          <button type="submit" name="guest" value="guest" class="btn btn-outline-primary btn-animated">👤 ゲストログイン</button>
        </form>

      </div>
    </div>
  </div>
</section>



<?php include 'footer.php'; ?>