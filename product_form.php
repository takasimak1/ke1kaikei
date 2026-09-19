<?php
/**
 * product_form.php
 * 商品 新規作成 / 編集
 * ?edit=recordId の場合は編集モード
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$record_id = $_GET['edit'] ?? null;
$is_edit   = !empty($record_id);
$error     = '';
$f         = [];

$fm = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, ["allowInsecure" => true]);

// 編集モード：既存レコード取得
if ($is_edit) {
    $res = $fm->getRecord($record_id);
    if (!$fm->isError($res)) {
        $f = $res['result']['response']['data'][0]['fieldData'];
    } else {
        $error = 'データ取得エラー';
    }
}

// POST: 保存処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $record_id  = $_POST['record_id'] ?? null;
    $is_edit    = !empty($record_id);

    $fieldData = [
        "商品名"     => trim($_POST['product_name'] ?? ''),
        "商品コード" => trim($_POST['product_code'] ?? ''),
        "分類"       => trim($_POST['bunrui']        ?? ''),
        "カテゴリー" => trim($_POST['category']      ?? ''),
        "価格"       => (float)($_POST['price']      ?? 0),
        "メーカー"   => trim($_POST['maker']         ?? ''),
        "商品説明"   => trim($_POST['description']   ?? ''),
    ];

    if (empty($fieldData['商品名'])) {
        $error = '商品名は必須です';
    } else {
        if ($is_edit) {
            $res = $fm->updateRecord($record_id, ["fieldData" => $fieldData]);
        } else {
            $res = $fm->createRecord(["fieldData" => $fieldData]);
        }

        if (!$fm->isError($res)) {
            $new_id = $is_edit ? $record_id : ($res['result']['response']['recordId'] ?? '');
            header('Location: product_detail.php?id=' . urlencode($new_id) . '&msg=saved');
            exit();
        } else {
            $error = 'APIエラー: ' . ($res['result']['messages'][0]['message'] ?? '不明');
        }
    }
    // エラー時はPOSTデータで上書き
    $f = array_merge($f, [
        '商品名'     => $_POST['product_name'] ?? '',
        '商品コード' => $_POST['product_code'] ?? '',
        '分類'       => $_POST['bunrui']        ?? '',
        'カテゴリー' => $_POST['category']      ?? '',
        '価格'       => $_POST['price']         ?? '',
        'メーカー'   => $_POST['maker']         ?? '',
        '商品説明'   => $_POST['description']   ?? '',
    ]);
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">

        <div class="d-flex align-items-center mb-3">
            <a href="products_list.php" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i> 一覧へ
            </a>
            <h2 class="mb-0">
                <i class="bi bi-<?= $is_edit ? 'pencil' : 'plus-circle' ?>"></i>
                <?= $is_edit ? '商品編集' : '商品登録' ?>
            </h2>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="record_id" value="<?= htmlspecialchars($record_id ?? '') ?>">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label fw-bold">商品名 <span class="text-danger">*</span></label>
                            <input type="text" name="product_name" class="form-control"
                                   value="<?= htmlspecialchars($f['商品名'] ?? '') ?>"
                                   placeholder="例: 翔寿120粒" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">商品コード</label>
                            <input type="text" name="product_code" class="form-control"
                                   value="<?= htmlspecialchars($f['商品コード'] ?? '') ?>"
                                   placeholder="例: 3231001">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">分類</label>
                            <input type="text" name="bunrui" class="form-control"
                                   value="<?= htmlspecialchars($f['分類'] ?? '') ?>"
                                   placeholder="例: サプリメント">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">カテゴリー</label>
                            <input type="text" name="category" class="form-control"
                                   value="<?= htmlspecialchars($f['カテゴリー'] ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">メーカー</label>
                            <input type="text" name="maker" class="form-control"
                                   value="<?= htmlspecialchars($f['メーカー'] ?? '') ?>">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">販売価格（税抜）</label>
                            <div class="input-group">
                                <span class="input-group-text">¥</span>
                                <input type="number" name="price" class="form-control"
                                       value="<?= htmlspecialchars($f['価格'] ?? '') ?>"
                                       placeholder="0">
                            </div>
                            <div class="form-text">原価率計算の基準になります</div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">商品説明</label>
                            <textarea name="description" class="form-control" rows="3"
                                      placeholder="商品の説明・剤形・内容量など"><?= htmlspecialchars($f['商品説明'] ?? '') ?></textarea>
                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> <?= $is_edit ? '更新' : '登録して原価入力へ' ?>
                        </button>
                        <a href="products_list.php" class="btn btn-outline-secondary">キャンセル</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
