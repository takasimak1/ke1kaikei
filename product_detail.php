<?php
//this.file product_detail.php
//fmRESTorのインクルード
use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';

// 修正者情報
$user = "admin"; // 例: ログインユーザー情報 (ここを適宜修正)
$ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';


//IDクエリー
$id = isset($_GET['id']) ? $_GET['id'] : '10';

// スクリプトパラメータを作成
$scriptParam = json_encode([
    "action" => "詳細画面",
    "recordId" => $id,
    "user" => $user,
    "ip" => $ip,
]);

//FMセッティング
include 'fm_setting.php';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

// Setting up parameters for get record
$GetRecord= array(
    "script" => "Log request",
    "script.param" => $scriptParam,
    "layout.response"=> $layout,
    //"_limit.USER_licence"=> ,
    //"_offset.USER_licence"=> 
);

$result = $fm->getRecord($id, $GetRecord);
if ($fm->isError($result)):
    include 'header.php';
?>
    <div class="alert alert-light text-center my-5 p-4 rounded shadow-sm">
        <h4 class="text-danger">😢 検索結果が見つかりませんでした</h4>
        <p class="text-muted">
            「<strong><?= htmlspecialchars($search_query) ?></strong>」に該当する商品が見つかりませんでした。<br>
            検索条件を変えて、もう一度お試しください。
        </p>
        <a href="products_list.php" class="btn btn-outline-primary mt-3">💡 すべての商品を見る</a>
    </div>
<?php
    include 'footer.php';
    exit();
endif;
/*
echo "<pre>";
print_r($result);
echo "</pre>";
exit();
*/
$response = $fm->getResponse($result);

//データベースインフォ
$dataInfo = $response['response']['dataInfo'];
//メンバー
$database = $dataInfo['database'];
$layout = $dataInfo['layout'];
$table = $dataInfo['table'];
$totalRecordCount = $dataInfo['totalRecordCount'];
$foundCount = $dataInfo['foundCount'];
$returnedCount = $dataInfo['returnedCount'];

// $response が期待する構造を持っているか確認
if (isset($response['response']['data']) && is_array($response['response']['data'])) {
    $records = $response['response']['data'];

    // $records にデータが存在するか確認
    if (!empty($records)) {
        // 最初のレコードが存在するか確認
        if (isset($records[0])) {
            $record = $records[0];
            // $record を使用した処理
        } else {
            // 最初のレコードが存在しない場合の処理
        }
    } else {
        // $records が空の場合の処理
    }
} else {
    // $response['response']['data'] が存在しない場合の処理
}

//var_dump($dataInfo);
/*echo "<pre>";
print_r($records);
echo "</pre>";
exit();*/
?>
<?php include 'header.php'; ?>
<div class="container mt-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary mb-0">詳細画面</h2>
        <a href="product_form.php?edit=new" class="btn btn-custom">
            <i class="bi bi-plus-circle me-2"></i>新規商品登録
        </a>
    </div>
    <div class="product-container">
        <div class="row g-4 align-items-start">
            <!-- 商品画像エリア -->
            <div class="col-md-4 product-cardtext-center">
                <img src="<?= htmlspecialchars($record['fieldData']['thumbnail_1']) ?>" alt="商品画像" class="img-fluid product-img"/>
                <?php
                if($record['fieldData']['thumbnail_2']!=="?"){ ?>
                <img src="<?= htmlspecialchars($record['fieldData']['thumbnail_2']) ?>" alt="商品画像_02" class="img-fluid product-img mt-2"/>
                <?php } ?>
            </div>

            <!-- 商品情報エリア -->
            <div class="col-md-8">
                <div class="product-card">
                    <h2 class="text-primary"> <?= htmlspecialchars($record['fieldData']['商品名']) ?> </h2>
                    <p class="text-muted">商品コード: <strong><?= htmlspecialchars($record['fieldData']['商品コード']) ?></strong></p>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">分類: <strong><?= htmlspecialchars($record['fieldData']['分類']) ?></strong></li>
                        <li class="list-group-item">
                            カテゴリー: <strong>
                                <?= htmlspecialchars($record['fieldData']['カテゴリー']) ?>
                                <?php if (!empty($record['fieldData']['カテゴリー_b'])): ?>
                                    / <?= htmlspecialchars($record['fieldData']['カテゴリー_b']) ?>
                                <?php endif; ?>
                                <?php if (!empty($record['fieldData']['カテゴリー_c'])): ?>
                                    / <?= htmlspecialchars($record['fieldData']['カテゴリー_c']) ?>
                                <?php endif; ?>
                            </strong>
                        </li>
                        <li class="list-group-item">
                            商品説明: <strong>
                                <?php
                                $description = htmlspecialchars($record['fieldData']['商品説明']);
                                if (mb_strlen($description) > 200):
                                    $shortDescription = mb_substr($description, 0, 200) . '...';
                                ?>
                                    <span class="short-text"><?= nl2br($shortDescription) ?></span>
                                    <span class="full-text d-none"><?= nl2br($description) ?></span>
                                    <button class="btn btn-link read-more">もっと読む</button>
                                <?php else: ?>
                                    <?= nl2br($description) ?>
                                <?php endif; ?>
                            </strong>
                        </li>
                    </ul>

                    <div class="mt-4">
                        <span class="badge bg-success badge-custom">価格: <?= htmlspecialchars($record['fieldData']['価格']) ?> 円</span>
                        <span class="badge bg-danger badge-custom">税込価格: <?= htmlspecialchars($record['fieldData']['税込価格']) ?> 円</span>
                        <span class="badge bg-warning badge-custom">在庫数: <?= htmlspecialchars($record['fieldData']['在庫数']) ?></span>
                    </div>

                    <?php
                    $startDate = new DateTime($record['fieldData']['販売開始日']);
                    $endDate = new DateTime($record['fieldData']['販売終了日']);
                    ?>
                    <p class="mt-3 text-muted">販売期間: <strong><?= htmlspecialchars($startDate->format('Y年m月d日')) ?> - <?= htmlspecialchars($endDate->format('Y年m月d日')) ?></strong></p>
                </div>
                <div class="mt-4 d-flex justify-content-center gap-3">
                    <form action="cart.php" method="post">
                        <input type="hidden" name="product_id" value="<?= htmlspecialchars($id) ?>">
                        <input type="hidden" name="product_name" value="<?= htmlspecialchars($record['fieldData']['商品名']) ?>">
                        <input type="hidden" name="price" value="<?= htmlspecialchars($record['fieldData']['税込価格']) ?>">
                        <button type="submit" class="btn btn-warning btn-lg shadow-sm">
                            🛒 カートに入れる
                        </button>
                    </form>
                    <a href="products_list.php" class="btn btn-outline-secondary btn-lg shadow-sm">
                        ← 商品一覧に戻る
                    </a>
                    <a href="product_form.php?edit=<?= $id ?>" class="btn btn-primary btn-lg shadow-sm">
                        ✏️ 修正する
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- もっと読む -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".read-more").forEach(function (button) {
        button.addEventListener("click", function () {
            const listItem = button.closest("li");
            listItem.querySelector(".short-text").classList.toggle("d-none");
            listItem.querySelector(".full-text").classList.toggle("d-none");
            button.remove(); // ボタンを削除
        });
    });
});
</script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<?php include 'footer.php'; ?>

