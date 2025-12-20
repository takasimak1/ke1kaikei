<?php
/**
 * File: expense_entry.php
 * 支出データの登録（科目マスタ連動版）
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// 支出用レイアウトに接続
$fm = new fmRESTor($host, $db, 'Expense_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));

// 科目マスタから「支出」のみ取得
$fmCat = new fmRESTor($host, $db, 'Category_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$catResult = $fmCat->getRecords(['_limit' => 100]);

$categories = [];
if (!$fmCat->isError($catResult)) {
    foreach ($catResult['result']['response']['data'] as $rec) {
        $f = $rec['fieldData'];
        // ★ ここを「支出」に変更 ★
        if ($f['区分'] === '支出' && (int)$f['使用フラグ'] === 1) {
            $categories[] = $rec;
        }
    }
}
usort($categories, function($a, $b) {
    return (int)$a['fieldData']['並び順'] <=> (int)$b['fieldData']['並び順'];
});

$message = "";
$message_class = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $fm_date = str_replace('-', '/', $_POST['date']);
    $parameters = [
        "fieldData" => [
            "日付"       => $fm_date,
            "科目ID"     => $_POST['category_id'],
            "金額"       => $_POST['amount'],
            "適用"       => $_POST['description'],
            "登録ユーザ" => $_SESSION['user']
        ]
    ];
    $result = $fm->createRecord($parameters);
    if (!$fm->isError($result)) {
        $message = "正常に登録されました。";
        $message_class = "alert-success";
    } else {
        $message = "登録に失敗しました。";
        $message_class = "alert-danger";
    }
}
include 'header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0">
                <div class="card-header bg-danger text-white text-center">
                    <h4 class="mb-0"><i class="bi bi-dash-circle"></i> 支出登録</h4>
                </div>
                <div class="card-body p-4">
                    <?php if ($message): ?>
                        <div class="alert <?= $message_class ?> d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-check-circle-fill"></i> <?= $message ?></span>
                            <?php if ($message_class === "alert-success"): ?>
                                <a href="account_list.php" class="btn btn-sm btn-success">履歴を見る</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold small">日付</label>
                            <input type="date" class="form-control form-control-lg" name="date" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold small">支出科目</label>
                            <select class="form-select form-select-lg" name="category_id" required>
                                <option value="">選択してください</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat['fieldData']['id']) ?>">
                                        <?= htmlspecialchars($cat['fieldData']['科目名']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold small">金額</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light text-secondary">¥</span>
                                <input type="number" class="form-control" name="amount" placeholder="0" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary fw-bold small">適用 (内容・備考)</label>
                            <textarea class="form-control" name="description" rows="2" placeholder="内容を入力してください"></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" name="submit" class="btn btn-danger btn-lg fw-bold">この内容で登録する</button>
                            <div class="row g-2">
                                <div class="col-6"><a href="top.php" class="btn btn-outline-secondary w-100">戻る</a></div>
                                <div class="col-6"><a href="account_list.php" class="btn btn-outline-info w-100">履歴一覧</a></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>