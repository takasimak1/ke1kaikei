<?php
//fmRESTorのインクルード
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';

//IDクエリー
$recordId = isset($_GET['edit']) ? $_GET['edit'] : 'new';


if($recordId !== 'new'){
//FMセッティング
include 'fm_setting.php';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

// Setting up parameters for get record
$GetRecord= array(
    "script" => "Log request",
    "script.param" => "Parameter from fmRESTor - get record",
    "layout.response"=> $layout,
    //"_limit.USER_licence"=> ,
    //"_offset.USER_licence"=> 
);

$result = $fm->getRecord($recordId, $GetRecord);
if(!$fm->isError($result)){
    //echo "Request succeeded: ";
} else {
    echo "該当するレコードがありません";
exit();
}
/*
echo "<pre>";
print_r($result);
echo "</pre>";
exit();
*/
$response = $fm->getResponse($result);

//データベースインフォ
$dataInfo = $response['response']['dataInfo'];
//メンバー
$database = $dataInfo['database'];
$layout = $dataInfo['layout'];
$table = $dataInfo['table'];
$totalRecordCount = $dataInfo['totalRecordCount'];
$foundCount = $dataInfo['foundCount'];
$returnedCount = $dataInfo['returnedCount'];

// $response が期待する構造を持っているか確認
if (isset($response['response']['data']) && is_array($response['response']['data'])) {
    $records = $response['response']['data'];

    // $records にデータが存在するか確認
    if (!empty($records)) {
        // 最初のレコードが存在するか確認
        if (isset($records[0])) {
            $record = $records[0];
            // $record を使用した処理
        } else {
            // 最初のレコードが存在しない場合の処理
        }
    } else {
        // $records が空の場合の処理
    }
} else {
    // $response['response']['data'] が存在しない場合の処理
}
}

//var_dump($dataInfo);
/*echo "<pre>";
print_r($records);
echo "</pre>";
exit();*/
?>
<?php include 'header.php'; ?>
<div class="container mt-0">
    <div class="product-container">
        <h2 class="text-center text-primary">商品情報編集</h2>
        <form action="submit_product.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="recordId" value="<?= htmlspecialchars($recordId) ?>">
            
            <div class="mb-3">
                <label for="productName" class="form-label">分類</label>
                <input type="text" id="classification" name="classification" class="form-control" value="<?= htmlspecialchars($record['fieldData']['分類'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label for="productName" class="form-label">商品名</label>
                <input type="text" id="productName" name="productName" class="form-control" value="<?= htmlspecialchars($record['fieldData']['商品名'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="productCode" class="form-label">商品コード</label>
                <input type="text" id="productCode" name="productCode" class="form-control" value="<?= htmlspecialchars($record['fieldData']['商品コード'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="category" class="form-label">カテゴリー</label>
                <input type="text" id="category" name="category" class="form-control" value="<?= htmlspecialchars($record['fieldData']['カテゴリー'] ?? '') ?>">
            </div>
            
            <div class="mb-3">
                <label for="price" class="form-label">価格</label>
                <input type="number" id="price" name="price" class="form-control" step="0.01" value="<?= htmlspecialchars($record['fieldData']['価格'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="stock" class="form-label">在庫数</label>
                <input type="number" id="stock" name="stock" class="form-control" value="<?= htmlspecialchars($record['fieldData']['在庫数'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">商品説明</label>
                <textarea id="description" name="description" class="form-control" rows="4"><?= htmlspecialchars($record['fieldData']['商品説明'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
                <label for="productImage" class="form-label">商品画像</label>
                <input type="file" id="productImage" name="productImage" class="form-control" accept="image/*">
                <img src="<?= $record['fieldData']['商品画像'] ?? '' ?>" class="product-img mt-2" alt="商品画像">
            </div>
            
            <div class="mb-3">
                <label for="productImage2" class="form-label">商品画像_02</label>
                <input type="file" id="productImage2" name="productImage2" class="form-control" accept="image/*">
                <img src="<?= $record['fieldData']['商品画像_02'] ?? '' ?>" class="product-img mt-2" alt="商品画像_02">
            </div>
            
            <div class="d-flex justify-content-center gap-3 mt-4">
                <button type="submit" class="btn btn-success btn-lg shadow-sm">✅ 登録・更新を送信</button>
                <a href="products_list.php" class="btn btn-outline-secondary btn-lg shadow-sm">← 商品一覧に戻る</a>
            </div>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>
