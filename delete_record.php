<?php
/**
 * delete_record.php
 * 汎用レコード削除ハンドラ
 * ?layout=レイアウト名&id=recordId&redirect=戻り先URL
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$layout  = $_GET['layout']   ?? '';
$id      = $_GET['id']       ?? '';
$redirect= $_GET['redirect'] ?? 'products_list.php';

// バリデーション
if (!$layout || !$id) {
    $_SESSION['flash_error'] = '削除パラメータが不正です (layout=' . htmlspecialchars($layout) . ', id=' . htmlspecialchars($id) . ')';
    header('Location: ' . $redirect);
    exit();
}

$fm = new fmRESTor($host, $db, $layout, $api_master_user, $api_master_pass, array("allowInsecure" => true));
$res = $fm->deleteRecord($id);

if ($fm->isError($res)) {
    $msg  = $res['result']['messages'][0]['message'] ?? '不明';
    $code = $res['result']['messages'][0]['code']    ?? '?';
    $_SESSION['flash_error'] = "削除失敗 [code:{$code}] {$msg} / layout={$layout} / id={$id}";
}

header('Location: ' . $redirect);
exit();
