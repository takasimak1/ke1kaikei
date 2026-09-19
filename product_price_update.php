<?php
/**
 * product_price_update.php
 * 商品の販売価格を更新
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$record_id   = $_POST['record_id']    ?? '';
$price       = (float)($_POST['price'] ?? 0);

if (!$record_id) {
    header('Location: products_list.php');
    exit();
}

$fm = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, ["allowInsecure" => true]);

$fm->updateRecord($record_id, [
    "fieldData" => [
        "価格" => $price,
    ]
]);

header("Location: product_detail.php?id=" . urlencode($record_id) . "&msg=saved");
exit();
