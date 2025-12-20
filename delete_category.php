<?php
/**
 * File: delete_category.php
 * 科目マスタのレコード削除
 */
use fmRESTor\fmRESTor;
session_start();

// ログインチェックとIDの有無を確認
if (!isset($_SESSION['user']) || !isset($_GET['id'])) {
    header('Location: category_master.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$recordId = $_GET['id']; // FileMakerの内部recordId

// 科目マスタ専用レイアウトに接続
$fm = new fmRESTor($host, $db, 'Category_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));

// レコード削除実行
$result = $fm->deleteRecord($recordId);

// 削除完了後、科目マスタ画面に戻る
header('Location: category_master.php');
exit();