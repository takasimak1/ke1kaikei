<?php
// =========================
// FileMaker 接続設定
// =========================
$host = 'sys.kei1.me';
$db   = 'sayou_DataAPI';

// =========================
// 認証
// =========================
$api_master_user = 'dataapi';
$api_master_pass = '2001';

// =========================
// レイアウト定義
// =========================
$layout_account              = 'Web_User_Account_API';
$layout_products             = 'Products_API';
$layout_materials            = 'Materials_API';
$layout_product_materials    = 'Product_Materials_API';
$layout_packaging_materials  = 'Packaging_Materials_API';
$layout_product_packaging    = 'Product_Packaging_API';

// Products_API レイアウト上のポータル名
define('PORTAL_MATERIALS',         'Materials');
define('PORTAL_PACKAGING',         'Packaging_Materials');
define('PORTAL_PRODUCT_MATERIALS', 'Product_Materials');
