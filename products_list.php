<?php
//this.file products_list.php
// ============================
// 商品リスト表示 (FileMaker Data API)
// ============================

use fmRESTor\fmRESTor;
session_start();
require_once __DIR__ . '/src/fmRESTor.php';
include 'config.php';

// アクション初期化
if (!isset ($_REQUEST['action'])) $_REQUEST['action']='';
$result = array();

// 検索条件初期化
$sort_title = $_GET['sort_item'] ?? 'カテゴリー';
$search_category = $_GET['search_category'] ?? 'カテゴリー';
$search_query = $_GET['search_query'] ?? '日用品';
$is_searched = isset($_GET['search_button']);


// FileMaker接続設定
include 'fm_setting.php';
$fm = new fmRESTor($host, $db, $layout, $user, $pass, array("allowInsecure" => true));

// **ページネーション設定**
$limit = 20; // 1ページあたりの表示件数
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1; // 現在のページ（最小1）
$offset = max(1, ($page - 1) * $limit);


// 現在のソート順を取得
$sort_order = $_GET['sort_order'] ?? 'ascend';
// データ取得クエリ設定
$parameters = array(
    "query" => array([
        $search_category => $search_query,
    ]),
    "sort" => [[
        "fieldName" => $sort_title,
        "sortOrder" => $sort_order // 🔥 昇順または降順を適用
    ]],
    "limit" => $limit,
    "offset" => $offset
);


$result = $fm->findRecords($parameters);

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

$response = $fm->getResponse($result);
$dataInfo = $response['response']['dataInfo'];
$records = $response['response']['data'];

$totalRecordCount = $dataInfo['totalRecordCount'];
$foundCount = $dataInfo['foundCount'];
$returnedCount = $dataInfo['returnedCount'];

// **総ページ数を計算**
$totalPages = ceil($foundCount / $limit);


include 'header.php';

?>
<div class="container mt-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-primary mb-0">商品一覧</h2>
        <a href="product_form.php?edit=new" class="btn btn-custom">
            <i class="bi bi-plus-circle me-2"></i>新規商品登録
        </a>
    </div>

    <div class="record-info">
        <p><i class="bi bi-list-ul"></i><strong>総レコード:</strong> <?= htmlspecialchars($totalRecordCount) ?>
        <i class="bi bi-search"></i><strong>ヒット数:</strong> <?= htmlspecialchars($foundCount) ?>
        <i class="bi bi-check-circle"></i><strong>表示数:</strong> <?= htmlspecialchars($returnedCount) ?></p>
    </div>
    
    <div class="row mb-3">
        <!-- 検索フォーム -->
        <div class="col-md-6 mb-3 d-flex justify-content-center">
            <form class="p-3 rounded shadow-sm bg-light" method="get" style="width: 350px;">
                <input type="hidden" name="page" value="1">
                <h5 class="text-primary mb-3">🔍 検索</h5>
                <div class="mb-2">
                    <label for="search-category" class="form-label fw-bold">検索項目</label>
                    <select id="search-category" name="search_category" class="form-select cute-input">
                        <?php
                        $fields = ['商品名', '商品コード', 'カテゴリー', '税込価格', '在庫数', '商品説明'];
                        foreach ($fields as $field) {
                            $selected = $search_category === $field ? 'selected' : '';
                            echo "<option value='$field' $selected>$field</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label for="search-query" class="form-label fw-bold">検索ワード</label>
                    <input type="text" class="form-control cute-input" id="search-query" name="search_query" value="<?= htmlspecialchars($search_query) ?>">
                </div>
                <button type="submit" name="search_button" class="btn btn-cute">💖 検索</button>
            </form>
        </div>
    
        <!-- ソートブロック -->
        <div class="col-md-6 mb-3 d-flex justify-content-center">
            <div class="p-3 rounded shadow-sm bg-light" style="width: 350px;">
                <h5 class="text-primary mb-3">↕ 並び替え</h5>
                <form method="get">
                    <!-- ソート対象フィールド選択 -->
                    <div class="mb-2">
                        <label for="sort-item" class="form-label fw-bold">ソート項目</label>
                        <select id="sort-item" name="sort_item" class="form-select cute-input">
                            <?php
                            foreach ($fields as $field) {
                                $selected = $sort_title === $field ? 'selected' : '';
                                echo "<option value='$field' $selected>$field</option>";
                            }
                            ?>
                        </select>
                    </div>
    
                    <!-- ソート順切り替え -->
                    <div class="mb-2">
                        <label class="form-label fw-bold">ソート順</label>
                        <div>
                            <?php
                            $next_sort_order = ($sort_order === 'ascend') ? 'descend' : 'ascend';
                            $sort_icon = ($sort_order === 'ascend') ? '🔼 昇順' : '🔽 降順';
                            ?>
                            <input type="hidden" name="search_category" value="<?= htmlspecialchars($search_category) ?>">
                            <input type="hidden" name="search_query" value="<?= htmlspecialchars($search_query) ?>">
                            <input type="hidden" name="sort_order" value="<?= $next_sort_order ?>">
                            <button type="submit" class="btn btn-cute"><?= $sort_icon ?></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row">
    <?php foreach ($records as $record): ?>
        <?php
        //サムネールをGDで生成
        /*
        $imageUrl = $record['fieldData']['商品画像']; // FileMakerの画像URL
        $thumbUrl = 'thumbnail.php?url=' . urlencode($imageUrl);
        */
        ?>
        <div class="col-md-4 mb-4">
            <div class="card product-card" onclick="location.href='product_detail.php?id=<?= $record['recordId'] ?>'">
                <img src="<?= htmlspecialchars($record['fieldData']['thumbnail_1']) ?>" alt="商品画像" class="img-fluid rounded">
                <!-- サムネールをGDで生成したとき
                <img src="<?= htmlspecialchars($thumbUrl) ?>" alt="商品画像" class="img-fluid rounded"> -->
                <div class="card-body">
                    <h5 class="card-title text-center"> <?= htmlspecialchars($record['fieldData']['商品名']) ?> </h5>
                    <p class="text-center"> 税込 <span class="product-price"><?= htmlspecialchars($record['fieldData']['税込価格']) ?></span></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
    
    <!-- ページネーション -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php
            // 現在のクエリパラメータを取得し、ページ番号だけ更新
            $queryParams = $_GET;
            
            if ($page > 1):
                $queryParams['page'] = $page - 1;
            ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query($queryParams) ?>">« 前へ</a>
                </li>
            <?php endif; ?>
    
            <?php for ($i = 1; $i <= $totalPages; $i++):
                $queryParams['page'] = $i;
            ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link" href="?<?= http_build_query($queryParams) ?>"> <?= $i ?> </a>
                </li>
            <?php endfor; ?>
    
            <?php if ($page < $totalPages):
                $queryParams['page'] = $page + 1;
            ?>
                <li class="page-item">
                    <a class="page-link" href="?<?= http_build_query($queryParams) ?>">次へ »</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
<script src="JS/formatPrices.js"></script>
<?php include 'footer.php'; ?>
