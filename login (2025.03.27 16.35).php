<?php
// this.file login.php
// fmRESTor のインクルード
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';

// FileMaker サーバー接続情報
include 'fm_setting.php';

// FileMaker オブジェクトの作成
$layout = 'account';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

$account = isset($_GET['account']) ? $_GET['account'] : '';
$password = isset($_GET['password']) ? $_GET['password'] : '';

$guest = isset($_GET['guest']) ? $_GET['guest'] : '';

$new = isset($_GET['new']) ? $_GET['new'] : '';

if($new == 'new'){
        //処理  アカウント登録画面に進む、未作成　account.php
        exit();
}

if($guest !== 'guest'){
    $findRecords = array(
        "query" => array(
            array(
                "account" => $account,
                "password" => $password,
            )
        )
    );
    $result = $fm->findRecords($findRecords);
    if(!$fm->isError($result)){
        //処理  存在したらtop.php に飛ぶ。ヘッダーのカートボタンの左にアカウント名が書かれたボタンを置く
    } else {
        //処理  アカウントがなければ、この画面を再度開き再入力を促す
    }
} else {
        //処理  top.php に飛ぶ。ヘッダーのカートボタンの左にゲストと書かれたボタンを置く
}

?>

<?php include 'header.php'; ?>
<?php include 'footer.php'; ?>
