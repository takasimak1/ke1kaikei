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

if($fm->isError($result)) {
    echo "<div class='alert alert-warning text-center my-5'>該当するレコードがありません</div>";
    exit();
}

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
<div class="container mt-5">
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
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <!-- 検索フォーム -->
        <form class="row gy-2 gx-3 align-items-center search-box p-3 rounded shadow-sm" method="get">
            <input type="hidden" name="page" value="1"> <!-- 🔥 ページ番号をリセット -->
            <div class="col-auto">
                <label for="search-category" class="form-label fw-bold text-primary">🔍 検索項目</label>
                <select id="search-category" name="search_category" class="form-select cute-input">
                    <?php
                    $fields = ['商品名', '商品コード', 'カテゴリー', '価格', '在庫数', '商品説明'];
                    foreach ($fields as $field) {
                        $selected = $search_category === $field ? 'selected' : '';
                        echo "<option value='$field' $selected>$field</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <label for="search-query" class="form-label fw-bold text-primary">🔍 検索ワード</label>
                <input type="text" class="form-control cute-input" id="search-query" name="search_query" value="<?= htmlspecialchars($search_query) ?>">
            </div>
            <div class="col-auto mt-4">
                <button type="submit" name="search_button" class="btn btn-cute">💖 検索</button>
            </div>
        </form>
    
        <!-- ソート選択 -->
        <form method="get" class="sort-box d-flex align-items-center">
            <input type="hidden" name="page" value="1"> <!-- 🔥 ページ番号をリセット -->
            <label for="item-select" class="fw-bold text-primary me-2">🔄 ソート：</label>
            <select id="item-select" name="sort_item" onchange="this.form.submit()" class="form-select cute-input w-auto me-2">
                <?php
                foreach ($fields as $field) {
                    $selected = $sort_title === $field ? 'selected' : '';
                    echo "<option value='$field' $selected>$field</option>";
                }
                ?>
            </select>
        
            <?php
            // 現在のソート順を取得（デフォルトは昇順）
            $sort_order = $_GET['sort_order'] ?? 'ascend';
        
            // 次回のソート順を設定（現在が昇順なら降順、降順なら昇順）
            $next_sort_order = ($sort_order === 'ascend') ? 'descend' : 'ascend';
        
            // アイコンを変更（昇順なら⬆、降順なら⬇）
            $sort_icon = ($sort_order === 'ascend') ? '🔼' : '🔽';
            ?>
        
            <!-- ソート順切り替えボタン -->
            <a href="?sort_item=<?= urlencode($sort_title) ?>&sort_order=<?= $next_sort_order ?>&page=1"
               class="btn btn-cute"><?= $sort_icon ?> 切り替え</a>
        </form>
    </div>
    
    <p class="text-muted text-end">現在のソート: <strong><?= htmlspecialchars($sort_title) ?></strong></p>


    <div class="row">
        <?php foreach ($records as $record): ?>
            <div class="col-md-4 mb-4">
                <div class="card product-card" onclick="location.href='product_detail.php?id=<?= $record['recordId'] ?>'">
                    <img src="<?= htmlspecialchars($record['fieldData']['商品画像']) ?>" alt="商品画像">
                    <div class="card-body">
                        <h5 class="card-title text-center"> <?= htmlspecialchars($record['fieldData']['商品名']) ?> </h5>
                        <p class="text-center"> 価格: <?= htmlspecialchars($record['fieldData']['価格']) ?> 円</p>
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
</nav></div>
<?php include 'footer.php'; ?>
