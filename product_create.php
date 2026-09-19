<?php
use fmRESTor\fmRESTor;

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// ----------------------------
// FileMaker 接続
// ----------------------------
$fm = new fmRESTor(
    $host,
    $db,
    $layout_products,
    $api_master_user,
    $api_master_pass,
    ["allowInsecure" => true]
);

// ----------------------------
// POST処理
// ----------------------------
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name  = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;

    // 簡易バリデーション
    if (empty($name)) {
        $error_message = "商品名を入力してください";
    } else {

        $data = [
            "fieldData" => [
                "商品名" => $name,
                "価格" => (int)$price
            ]
        ];

        $res = $fm->createRecord($data);

        // ★ 成功時 → 詳細ページへ
        if (!$fm->isError($res)) {
            $newId = $res['result']['response']['recordId'];
            header("Location: product_detail.php?id=" . $newId);
            exit();
        } else {
            $error_message = "登録に失敗しました";

            // デバッグ（必要ならコメント解除）
            // echo "<pre>";
            // print_r($res);
            // echo "</pre>";
        }
    }
}

include 'header.php';
?>

<div class="container mt-5">
    <h2 class="mb-4">商品登録</h2>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (!empty($error_message)) : ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error_message) ?>
                </div>
            <?php endif; ?>

            <form method="post">

                <div class="mb-3">
                    <label class="form-label">商品名</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">価格</label>
                    <input type="number" name="price" class="form-control" min="0">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">
                        登録
                    </button>

                    <a href="products_list.php" class="btn btn-secondary">
                        戻る
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

<?php include 'footer.php'; ?>