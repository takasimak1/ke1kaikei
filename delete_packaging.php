<?php
/**
 * delete_packaging.php
 * 包装資材構成明細を削除
 * Product_Packaging テーブルを product_id + packaging_id で検索して削除
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$product_id   = $_GET['product_id']   ?? '';
$packaging_id = $_GET['packaging_id'] ?? '';
$redirect     = $_GET['redirect']     ?? 'products_list.php';

if (!$product_id || !$packaging_id) {
    $_SESSION['flash_error'] = '削除パラメータが不正です';
    header('Location: ' . $redirect);
    exit();
}

$fm = new fmRESTor($host, $db, $layout_product_packaging, $api_master_user, $api_master_pass, array("allowInsecure" => true));

// product_id + packaging_id で検索
$find = array(
    "query" => array(array(
        "product_id"   => "==" . $product_id,
        "packaging_id" => "==" . $packaging_id,
    ))
);

$res = $fm->findRecords($find);

if ($fm->isError($res)) {
    $msg  = $res['result']['messages'][0]['message'] ?? '不明';
    $code = $res['result']['messages'][0]['code']    ?? '?';
    // code 401 = レコードなし（すでに削除済み）
    if ($code != '401') {
        $_SESSION['flash_error'] = "削除対象が見つかりません [code:{$code}] {$msg}";
    }
    header('Location: ' . $redirect);
    exit();
}

// 見つかったレコードを全削除（通常1件のはず）
$rows = $res['result']['response']['data'] ?? array();
foreach ($rows as $rec) {
    $del = $fm->deleteRecord($rec['recordId']);
    if ($fm->isError($del)) {
        $msg  = $del['result']['messages'][0]['message'] ?? '不明';
        $code = $del['result']['messages'][0]['code']    ?? '?';
        $_SESSION['flash_error'] = "削除失敗 [code:{$code}] {$msg}";
    }
}

header('Location: ' . $redirect);
exit();
