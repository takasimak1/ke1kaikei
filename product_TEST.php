<?php
use fmRESTor\fmRESTor;

// FileMaker 接続設定
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';

// **FileMaker API 接続**
include 'fm_setting.php';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

// **FileMaker API の値一覧取得エンドポイント**
$url = "{$host}/fmi/data/vLatest/databases/{$db}/valueLists";

// **FileMaker のセッショントークンを取得**
$token = $fm->getSessionToken();
if (!$token) {
    die("認証エラー: " . print_r($fm->getLastError(), true));
}

// **cURLを使ってFileMaker APIを直接リクエスト**
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $token",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

// **エラーチェック**
if (!$response) {
    die("値一覧の取得に失敗しました");
}

// **JSONデコード**
$data = json_decode($response, true);

// **値一覧のデータ取得**
$valueLists = $data['response']['valueLists'] ?? [];

// **デバッグ用に出力**
echo "<pre>";
print_r($valueLists);
echo "</pre>";
?>