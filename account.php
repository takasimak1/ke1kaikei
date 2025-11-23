<?php
// this.file account.php
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';
include 'fm_setting.php';

$layout = 'account';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

$isNew = isset($_GET['new']) ? true : false;
$accountName = isset($_SESSION['user']) ? $_SESSION['user'] : "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($isNew) {
            // 新規登録処理
    $newAccount = [
        "fieldData" => [
            "account" => $_POST['account'],
            "password" => $_POST['password'],
            "email" => $_POST['email'],
        ]
    ];
    $result = $fm->createRecord($newAccount);
    if (!$fm->isError($result)) {
        $_SESSION['user'] = $_POST['account'];
        header("Location: top.php");
        exit();
    } else {
        echo "<pre>";
        print_r($result);
        echo "</pre>";
        exit();
    }
    }
}

if (!$isNew && $accountName) {
    $findRecords = [
        "query" => [["account" => $accountName]]
    ];
    $result = $fm->findRecords($findRecords);
    
    
    if ($fm->isError($result)) {
        echo "<p class='text-danger'>アカウント情報が見つかりません。</p>";
    } else {
        $record = $result['result']['response']['data'][0]['fieldData'];
    }
}


?>

<?php include 'header.php'; ?>

<div class="container mt-4">
    <?php if($isNew){ ?>
        <h2>新規登録</h2>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">アカウント名</label>
                <input type="text" name="account" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">パスワード</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">メールアドレス</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">登録</button>
        </form>
    <?php } else { if($accountName){ ?>
        <h2>アカウント情報</h2>
        <?php if(!empty($record['account'])){ ?>
            <p><strong>アカウント名:</strong> <?= htmlspecialchars($record['account']) ?></p>
            <p><strong>メール:</strong> <?= htmlspecialchars($record['email']) ?></p>
        <?php } else { ?>
            <p>アカウント情報が見つかりません。</p>
        <?php } ?>
    <?php } ?>
        <p>
         <a href="<?= $_SERVER['HTTP_REFERER'] ?? 'login.php' ?>" class="btn btn-cute">← 戻る</a>
        </p>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>
