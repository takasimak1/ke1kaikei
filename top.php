<?php
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// 商品数・原材料数・包装資材数を取得
$fm_prod = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, array("allowInsecure" => true));
$res_prod = $fm_prod->getRecords(array('_limit' => 200));
$products = array();
$count_prod = 0;
$avg_cost_rate = 0;
$alert_count = 0;

if (!$fm_prod->isError($res_prod)) {
    $rows = $res_prod['result']['response']['data'] ?? array();
    $count_prod = count($rows);
    $total_rate = 0;
    $rate_count = 0;
    foreach ($rows as $rec) {
        $f = $rec['fieldData'];
        $price = (float)($f['価格'] ?? 0);
        $rate  = (float)($f['原価率'] ?? 0);
        $products[] = array(
            'recordId'   => $rec['recordId'],
            'name'       => $f['商品名'] ?? '',
            'code'       => $f['商品コード'] ?? '',
            'price'      => $price,
            'cost'       => (float)($f['原価合計'] ?? 0),
            'cost_rate'  => $rate,
            'gross_rate' => (float)($f['粗利率'] ?? 0),
        );
        if ($price > 0) {
            $total_rate += $rate;
            $rate_count++;
            if ($rate > 0.7) $alert_count++;
        }
    }
    if ($rate_count > 0) $avg_cost_rate = $total_rate / $rate_count;
}

$fm_mat = new fmRESTor($host, $db, $layout_materials, $api_master_user, $api_master_pass, array("allowInsecure" => true));
$res_mat = $fm_mat->getRecords(array('_limit' => 1));
$count_mat = 0;
if (!$fm_mat->isError($res_mat)) {
    $count_mat = $res_mat['result']['response']['dataInfo']['totalRecordCount'] ?? 0;
}

$fm_pkg = new fmRESTor($host, $db, $layout_packaging_materials, $api_master_user, $api_master_pass, array("allowInsecure" => true));
$res_pkg = $fm_pkg->getRecords(array('_limit' => 1));
$count_pkg = 0;
if (!$fm_pkg->isError($res_pkg)) {
    $count_pkg = $res_pkg['result']['response']['dataInfo']['totalRecordCount'] ?? 0;
}

include 'header.php';
?>

<!-- ウェルカムバー -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-0">ダッシュボード</h2>
        <div class="text-muted small"><?= date('Y年n月j日（D）', strtotime('now')) ?> &nbsp;
            ログイン中: <strong><?= htmlspecialchars($_SESSION['user']) ?></strong>
        </div>
    </div>
</div>

<!-- KPIカード -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0" style="border-left:4px solid #1b3a4b!important">
            <div class="card-body text-center py-3">
                <div class="text-muted small mb-1">登録商品数</div>
                <div class="display-6 fw-bold text-dark"><?= $count_prod ?></div>
                <div class="text-muted small">商品</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body text-center py-3">
                <div class="text-muted small mb-1">平均原価率</div>
                <div class="display-6 fw-bold <?= $avg_cost_rate > 0.6 ? 'text-danger' : ($avg_cost_rate > 0.4 ? 'text-warning' : 'text-success') ?>">
                    <?= $count_prod > 0 ? round($avg_cost_rate * 100, 1) . '%' : '—' ?>
                </div>
                <div class="text-muted small">全商品平均</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body text-center py-3">
                <div class="text-muted small mb-1">原材料マスター</div>
                <div class="display-6 fw-bold text-dark"><?= $count_mat ?></div>
                <div class="text-muted small">件</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body text-center py-3">
                <div class="text-muted small mb-1">包装資材マスター</div>
                <div class="display-6 fw-bold text-dark"><?= $count_pkg ?></div>
                <div class="text-muted small">件</div>
            </div>
        </div>
    </div>
</div>

<!-- メニューカード -->
<div class="row g-3 mb-4">

    <!-- 商品一覧 -->
    <div class="col-md-4">
        <a href="products_list.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 menu-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="menu-icon bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-box fs-3"></i>
                        </span>
                        <h5 class="mb-0 ms-3 text-dark">商品一覧</h5>
                    </div>
                    <p class="text-muted small mb-0">登録商品の原価率・粗利率を一覧表示。商品をクリックで原価入力へ。</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <span class="text-primary small fw-bold">開く <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </a>
    </div>

    <!-- 商品登録 -->
    <div class="col-md-4">
        <a href="product_form.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 menu-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="menu-icon bg-success bg-opacity-10 text-success">
                            <i class="bi bi-plus-circle fs-3"></i>
                        </span>
                        <h5 class="mb-0 ms-3 text-dark">商品登録</h5>
                    </div>
                    <p class="text-muted small mb-0">新しい商品を登録し、原材料・包装資材を紐付けて原価を計算します。</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <span class="text-success small fw-bold">登録する <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </a>
    </div>

    <!-- 原材料マスター -->
    <div class="col-md-4">
        <a href="materials_list.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 menu-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="menu-icon bg-info bg-opacity-10 text-info">
                            <i class="bi bi-bezier fs-3"></i>
                        </span>
                        <h5 class="mb-0 ms-3 text-dark">原材料マスター</h5>
                    </div>
                    <p class="text-muted small mb-0">原材料の単価・仕入先を管理します。単価を更新すると関連商品の原価に反映されます。</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <span class="text-info small fw-bold">管理する <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </a>
    </div>

    <!-- 包装資材マスター -->
    <div class="col-md-4">
        <a href="packaging_list.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 menu-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="menu-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-box-seam fs-3"></i>
                        </span>
                        <h5 class="mb-0 ms-3 text-dark">包装資材マスター</h5>
                    </div>
                    <p class="text-muted small mb-0">段ボール・シュリンク・ポリシートなど包装資材の単価を管理します。</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <span class="text-warning small fw-bold">管理する <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </a>
    </div>

    <!-- 原材料登録 -->
    <div class="col-md-4">
        <a href="material_create.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 menu-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="menu-icon bg-secondary bg-opacity-10 text-secondary">
                            <i class="bi bi-plus-square fs-3"></i>
                        </span>
                        <h5 class="mb-0 ms-3 text-dark">原材料登録</h5>
                    </div>
                    <p class="text-muted small mb-0">新しい原材料を登録します。材料名・仕入先・単価・単位を入力してください。</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <span class="text-secondary small fw-bold">登録する <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </a>
    </div>

    <!-- 包装資材登録 -->
    <div class="col-md-4">
        <a href="packaging_create.php" class="text-decoration-none">
            <div class="card h-100 shadow-sm border-0 menu-card">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <span class="menu-icon bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-plus-square-dotted fs-3"></i>
                        </span>
                        <h5 class="mb-0 ms-3 text-dark">包装資材登録</h5>
                    </div>
                    <p class="text-muted small mb-0">新しい包装資材を登録します。資材名・単価・単位を入力してください。</p>
                </div>
                <div class="card-footer bg-transparent border-0 pt-0 pb-3 px-4">
                    <span class="text-danger small fw-bold">登録する <i class="bi bi-arrow-right"></i></span>
                </div>
            </div>
        </a>
    </div>

</div>

<!-- 商品一覧サマリーテーブル -->
<?php if (!empty($products)): ?>
<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-table"></i> 商品原価サマリー</span>
        <a href="products_list.php" class="btn btn-sm btn-outline-primary">全件表示</a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>商品名</th>
                    <th class="text-end">販売価格</th>
                    <th class="text-end">原価合計</th>
                    <th class="text-center">原価率</th>
                    <th class="text-center">粗利率</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (array_slice($products, 0, 8) as $p):
                $rate_pct = round($p['cost_rate'] * 100, 1);
                if ($rate_pct > 70)     $badge = 'bg-danger';
                elseif ($rate_pct > 50) $badge = 'bg-warning text-dark';
                else                    $badge = 'bg-success';
            ?>
            <tr onclick="location.href='product_detail.php?id=<?= $p['recordId'] ?>'" style="cursor:pointer">
                <td class="fw-bold"><?= htmlspecialchars($p['name']) ?></td>
                <td class="text-end">¥<?= $p['price'] > 0 ? number_format($p['price']) : '—' ?></td>
                <td class="text-end">¥<?= $p['cost'] > 0 ? number_format($p['cost'], 0) : '—' ?></td>
                <td class="text-center">
                    <?php if ($p['price'] > 0): ?>
                    <span class="badge <?= $badge ?>"><?= $rate_pct ?>%</span>
                    <?php else: ?>
                    <span class="text-muted small">未設定</span>
                    <?php endif; ?>
                </td>
                <td class="text-center">
                    <?php if ($p['price'] > 0): ?>
                    <span class="badge bg-primary"><?= round($p['gross_rate'] * 100, 1) ?>%</span>
                    <?php else: ?>
                    <span class="text-muted small">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<style>
.menu-card { transition: transform .15s, box-shadow .15s; cursor: pointer; }
.menu-card:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(0,0,0,0.1) !important; }
.menu-icon { display: inline-flex; align-items: center; justify-content: center; width: 52px; height: 52px; border-radius: 12px; }
</style>

<?php include 'footer.php'; ?>
