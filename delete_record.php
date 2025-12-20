<?php
/**
 * File: delete_record.php
 * レコード削除処理
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user']) || !isset($_GET['id']) || !isset($_GET['type'])) {
    header('Location: account_list.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$recordId = $_GET['id'];
$type = $_GET['type']; // 'income' or 'expense'
$layout = ($type === 'income') ? 'Income_API' : 'Expense_API';

$fm = new fmRESTor($host, $db, $layout, $api_master_user, $api_master_pass, array("allowInsecure" => true));

// FileMakerのレコードIDを指定して削除
$result = $fm->deleteRecord($recordId);

// 元の一覧画面に戻る
header('Location: account_list.php');
exit();