<?php
/**
 * product_material_create.php
 * 商品×原材料 構成明細を登録
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$product_id  = trim($_POST['product_id']  ?? '');
$redirect_id = trim($_POST['redirect_id'] ?? '');
$material_id = trim($_POST['material_id'] ?? '');
$quantity    = (float)($_POST['quantity']   ?? 0);
$unit_price  = (float)($_POST['unit_price'] ?? 0);

if (!$product_id || !$material_id) {
    header('Location: products_list.php');
    exit();
}

$fm = new fmRESTor($host, $db, $layout_product_materials, $api_master_user, $api_master_pass, ["allowInsecure" => true]);

$data = [
    "fieldData" => [
        "product_id"  => $product_id,
        "material_id" => $material_id,
        "使用量"      => $quantity,
        "単価"        => $unit_price,
    ]
];

$res = $fm->createRecord($data);

// エラー時はセッションにメッセージを保存
if ($fm->isError($res)) {
    $msg  = $res['result']['messages'][0]['message'] ?? '不明';
    $code = $res['result']['messages'][0]['code']    ?? '?';
    $_SESSION['flash_error'] = "原材料登録失敗 [code:{$code}] {$msg} / product_id={$product_id} / material_id={$material_id}";
}

$back = $redirect_id ?: '';
header("Location: product_detail.php?id=" . urlencode($back));
exit();
