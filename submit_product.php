<?php
// fmRESTor のインクルード
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';

// FileMaker サーバー接続情報
include 'fm_setting.php';

// FileMaker オブジェクトの作成
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

// フォームからのデータ受け取り
$classification = $_POST['classification'] ?? '';
$productName = $_POST['productName'] ?? '';
$productCode = $_POST['productCode'] ?? '';
$manufacturer = $_POST['manufacturer'] ?? '';
$category = $_POST['category'] ?? '';
$categoryB = $_POST['categoryB'] ?? '';
$categoryC = $_POST['categoryC'] ?? '';
$price = $_POST['price'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$description = $_POST['description'] ?? '';
$startDate = $_POST['startDate'] ?? '';
$endDate = $_POST['endDate'] ?? '';
$isPublic = isset($_POST['isPublic']) ? (int)$_POST['isPublic'] : 0;
$imageUrl = $_POST['imageUrl'] ?? '';
$recordId = $_POST['recordId'] ?? '';

// 画像データ受け取り
$productImage = $_FILES['productImage'] ?? null;
$productImage2 = $_FILES['productImage2'] ?? null;

// エラーメッセージ格納用配列
$errors = [];

// 必須項目のバリデーション
if (empty($classification)) {
    $errors[] = '分類は必須項目です。';
}
if (empty($productName)) {
    $errors[] = '商品名は必須項目です。';
}
if (empty($productCode)) {
    $errors[] = '商品コードは必須項目です。';
}
if ($price <= 0) {
    $errors[] = '価格は正の数値で入力してください。';
}
if ($stock < 0) {
    $errors[] = '在庫数は0以上の数値で入力してください。';
}

// エラーがない場合、FileMaker にデータを追加または編集
if (empty($errors)) {
    // 日付を米国形式に変換
    $startDate = !empty($startDate) ? date('m/d/Y', strtotime($startDate)) : '';
    $endDate = !empty($endDate) ? date('m/d/Y', strtotime($endDate)) : '';

    // レコードデータ
    $recordData = [
        "fieldData" => [
            '分類' => $classification,
            '商品名' => $productName,
            '商品コード' => $productCode,
            'メーカー' => $manufacturer,
            'カテゴリー' => $category,
            'カテゴリー_b' => $categoryB,
            'カテゴリー_c' => $categoryC,
            '価格' => (float)$price,
            '在庫数' => (int)$stock,
            '商品説明' => $description,
            '販売開始日' => $startDate,
            '販売終了日' => $endDate,
            '公開フラグ' => $isPublic,
            '画像URL' => $imageUrl,
        ]
    ];

    if ($recordId === "new") {
        // 新規レコード作成
        $result = $fm->createRecord($recordData);
        if (!$fm->isError($result)) {
            $response = $fm->getResponse($result);
            $recordId = $response['response']['recordId'];
            $message = "新規レコードの作成に成功しました。";
        } else {
            $errorInfo = $fm->getResponse($result);
            $message = "新規レコードの作成に失敗しました。エラー: " . ($errorInfo['messages'][0]['message'] ?? '不明なエラー');
        }
    } else {
        // 既存レコード編集
        $result = $fm->editRecord($recordId, $recordData);
        if (!$fm->isError($result)) {
            $message = "レコードの編集に成功しました。";
        } else {
            $errorInfo = $fm->getResponse($result);
            $message = "レコードの編集に失敗しました。エラー: " . ($errorInfo['messages'][0]['message'] ?? '不明なエラー');
        }
    }

    // 画像アップロード処理
    function uploadFileToContainer($fm, $recordId, $fieldName, $file) {
        if ($file && $file['error'] === UPLOAD_ERR_OK) {
            $fileName = $file['name'];
            $result = $fm->uploadFormDataToContainer($recordId, $fieldName, 1, $file);
            if ($fm->isError($result)) {
                $errorInfo = $fm->getResponse($result);
                return "{$fieldName} への {$fileName} のアップロードに失敗しました。エラー: " . $errorInfo['messages'][0]['message'];
            } else {
                return "{$fieldName} への {$fileName} のアップロードに成功しました。";
            }
        }
        return "{$fieldName} にファイルがアップロードされていません。";
    }

    // 画像アップロード実行
    if ($recordId !== "new") {
        $message .= "<br>" . uploadFileToContainer($fm, $recordId, '商品画像', $productImage);
        $message .= "<br>" . uploadFileToContainer($fm, $recordId, '商品画像_02', $productImage2);
    }

} else {
    // エラーメッセージのセット
    $message = implode("<br>", $errors);
}

?>

<?php include 'header.php'; ?>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="max-width: 500px; width: 100%;">
            <div class="card-body text-center">
                <h3 class="card-title text-primary">処理結果</h3>
                <p class="card-text"><?= nl2br($message) ?></p>
                <a href="products_list.php" class="btn btn-primary mt-3">トップ画面へ戻る</a>
            </div>
        </div>
    </div>
<?php include 'footer.php'; ?>
