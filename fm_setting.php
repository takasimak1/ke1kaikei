<?php
// fm設定 - データベース名とレイアウト定義
$host = 'sys.kei1.me'; // ホスト名は公開可能
$db = 'wakan_DataAPI';

// 機能ごとのレイアウト名 (FileMaker側で作成を推奨)
$layout_account = 'Web_User_Account_API'; // Webユーザーの認証・登録用
$layout_income  = 'Income_API';            // 収入レコードの操作用
$layout_expense = 'Expense_API';           // 支出レコードの操作用
$layout_staff   = 'Staff_API';             // スタッフ情報（管理者用）

// API接続用の機密情報を読み込む
require_once __DIR__ . '/fm_config_secret.php';

// 読み込んだ機密情報を、他のファイルで使用するための変数に格納
$api_master_user = $api_master_user;
$api_master_pass = $api_master_pass;
?>