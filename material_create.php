<?php
/**
 * material_create.php
 * 原材料マスター 新規作成
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name       = trim($_POST['name']       ?? '');
    $code       = trim($_POST['code']       ?? '');
    $supplier   = trim($_POST['supplier']   ?? '');
    $unit_price = (float)($_POST['unit_price'] ?? 0);
    $unit       = trim($_POST['unit']       ?? '');
    $note       = trim($_POST['note']       ?? '');

    if (!$name) {
        $error = '材料名は必須です';
    } else {
        $fm = new fmRESTor($host, $db, $layout_materials, $api_master_user, $api_master_pass, ["allowInsecure" => true]);
        $res = $fm->createRecord([
            "fieldData" => [
                "材料名"     => $name,
                "材料コード" => $code,
                "仕入先"     => $supplier,
                "単価"       => $unit_price,
                "単位"       => $unit,
                "備考"       => $note,
                "更新日"     => date('Y/m/d'),
            ]
        ]);

        if (!$fm->isError($res)) {
            header('Location: materials_list.php?msg=created');
            exit();
        } else {
            $error = 'APIエラー: ' . ($res['result']['messages'][0]['message'] ?? '不明');
        }
    }
}

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="d-flex align-items-center mb-3">
            <a href="materials_list.php" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i> 一覧へ
            </a>
            <h2 class="mb-0"><i class="bi bi-plus-circle"></i> 原材料追加</h2>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <form method="POST">

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">材料名 <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                   value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                                   placeholder="例: 翔寿カプセル" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">材料コード</label>
                            <input type="text" name="code" class="form-control"
                                   value="<?= htmlspecialchars($_POST['code'] ?? '') ?>"
                                   placeholder="例: 5337004">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">仕入先</label>
                            <input type="text" name="supplier" class="form-control"
                                   value="<?= htmlspecialchars($_POST['supplier'] ?? '') ?>"
                                   placeholder="例: 三生医薬">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">単価（円）<span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">¥</span>
                                <input type="number" step="0.01" name="unit_price" class="form-control"
                                       value="<?= htmlspecialchars($_POST['unit_price'] ?? '') ?>"
                                       placeholder="0.00" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">単位</label>
                            <input type="text" name="unit" class="form-control"
                                   value="<?= htmlspecialchars($_POST['unit'] ?? '') ?>"
                                   placeholder="例: 粒 / 個 / g">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">備考</label>
                            <textarea name="note" class="form-control" rows="2"
                                      placeholder="仕入れ数量・条件など"><?= htmlspecialchars($_POST['note'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button class="btn btn-primary px-4">
                            <i class="bi bi-save"></i> 登録
                        </button>
                        <a href="materials_list.php" class="btn btn-outline-secondary">キャンセル</a>
                    </div>

                </form>
            </div>
        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
