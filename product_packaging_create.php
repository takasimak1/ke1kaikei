<?php
/**
 * product_packaging_create.php
 * 商品×包装資材 構成明細を登録
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$product_id  = $_POST['product_id']  ?? '';
$redirect_id = $_POST['redirect_id'] ?? '';
$packaging_id= $_POST['packaging_id']?? '';
$quantity    = (float)($_POST['quantity']   ?? 0);
$unit_price  = (float)($_POST['unit_price'] ?? 0);

if (!$product_id || !$packaging_id) {
    header('Location: products_list.php');
    exit();
}

$fm = new fmRESTor($host, $db, $layout_product_packaging, $api_master_user, $api_master_pass, ["allowInsecure" => true]);

$data = [
    "fieldData" => [
        "product_id"   => $product_id,
        "packaging_id" => $packaging_id,
        "使用数"       => $quantity,
        "単価"         => $unit_price,
    ]
];

$res = $fm->createRecord($data);

if ($fm->isError($res)) {
    $msg  = $res['result']['messages'][0]['message'] ?? '不明';
    $code = $res['result']['messages'][0]['code']    ?? '?';
    $_SESSION['flash_error'] = "包装資材登録失敗 [code:{$code}] {$msg} / product_id={$product_id} / packaging_id={$packaging_id}";
}

header("Location: product_detail.php?id=" . urlencode($redirect_id ?: $product_id));
exit();
