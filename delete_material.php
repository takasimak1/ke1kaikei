<?php
/**
 * delete_material.php
 * 原材料構成明細を削除
 * Product_Materials テーブルを product_id + material_id で検索して削除
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$product_id  = $_GET['product_id']  ?? '';
$material_id = $_GET['material_id'] ?? '';
$redirect    = $_GET['redirect']    ?? 'products_list.php';

if (!$product_id || !$material_id) {
    $_SESSION['flash_error'] = '削除パラメータが不正です';
    header('Location: ' . $redirect);
    exit();
}

$fm = new fmRESTor($host, $db, $layout_product_materials, $api_master_user, $api_master_pass, array("allowInsecure" => true));

$find = array(
    "query" => array(array(
        "product_id"  => "==" . $product_id,
        "material_id" => "==" . $material_id,
    ))
);

$res = $fm->findRecords($find);

if ($fm->isError($res)) {
    $code = $res['result']['messages'][0]['code'] ?? '?';
    if ($code != '401') {
        $msg = $res['result']['messages'][0]['message'] ?? '不明';
        $_SESSION['flash_error'] = "削除対象が見つかりません [code:{$code}] {$msg}";
    }
    header('Location: ' . $redirect);
    exit();
}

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
