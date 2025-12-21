<?php
/**
 * File: account.php
 * アカウント登録・情報表示
 */
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
// config.php と fm_setting.php の読み込み順序に注意
require_once 'fm_setting.php'; 

$layout = 'Web_User_Account_API';
$fm = new fmRESTor($host, $db, $layout, $api_master_user, $api_master_pass, array("allowInsecure" => true));

$isNew = isset($_GET['new']) ? true : false;
$accountName = $_SESSION['user'] ?? "";
$errorMsg = "";

// --- account.php 修正案 ---

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isNew) {
    $acc = trim($_POST['account'] ?? '');
    
    // 1. まず重複チェックを行う
    $checkFind = [
        "query" => [["account" => "==" . $acc]]
    ];
    $checkResult = $fm->findRecords($checkFind);
    
    // FileMaker APIは「見つからない」時にエラーコード 401 を返します
    // つまり、エラーではない（レコードが見つかった）場合は「重複あり」となります
    if (!$fm->isError($checkResult)) {
        $errorMsg = "このアカウント名は既に登録されています。別の名前を入力してください。";
    } else {
        // 2. 重複がなければ登録を実行
        $newAccount = [
            "fieldData" => [
                "account"  => $acc,
                "password" => $_POST['password'],
                "email"    => $_POST['email'],
            ]
        ];
        $result = $fm->createRecord($newAccount);

        if (!$fm->isError($result)) {
            $_SESSION['user'] = $acc;
            header("Location: top.php");
            exit();
        } else {
            // ここでエラーの詳細を表示して原因を特定する
            $errorMsg = "APIエラー: " . $result['messages'][0]['message'] . " (Code: " . $result['messages'][0]['code'] . ")";
        }
    }
}

// アカウント情報取得（既存ユーザー）
$record = [];
if (!$isNew && $accountName) {
    $findRecords = [
        "query" => [["account" => "==" . $accountName]] // 完全一致検索
    ];
    $result = $fm->findRecords($findRecords);
    
    if (!$fm->isError($result)) {
        $record = $result['result']['response']['data'][0]['fieldData'];
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <?php if($isNew): ?>
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold text-primary"><i class="bi bi-person-plus-fill"></i> 新規登録</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if($errorMsg): ?>
                            <div class="alert alert-danger"><?= htmlspecialchars($errorMsg) ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label fw-bold">アカウント名</label>
                                <input type="text" name="account" class="form-control" placeholder="例: tanaka" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">パスワード</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">メールアドレス</label>
                                <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">アカウントを作成</button>
                                <a href="index.php" class="btn btn-link text-secondary">ログインに戻る</a>
                            </div>
                        </form>
                    </div>
                </div>

            <?php else: ?>
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3">
                        <h4 class="mb-0 fw-bold"><i class="bi bi-person-circle"></i> アカウント情報</h4>
                    </div>
                    <div class="card-body p-4">
                        <?php if(!empty($record['account'])): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <label class="text-muted small">アカウント名</label>
                                <div class="fs-5 fw-bold"><?= htmlspecialchars($record['account']) ?></div>
                            </div>
                            <div class="mb-4">
                                <label class="text-muted small">メールアドレス</label>
                                <div class="fs-5"><?= htmlspecialchars($record['email']) ?></div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-warning">アカウント情報が見つかりません。</div>
                        <?php endif; ?>

                        <div class="d-flex justify-content-between">
                            <a href="top.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> 戻る
                            </a>
                            <a href="logout.php" class="btn btn-danger">ログアウト</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>