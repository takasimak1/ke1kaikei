<?php
/**
 * products_list.php
 * 商品一覧（改良版）
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$fm = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, ["allowInsecure" => true]);
$res = $fm->getRecords(['_limit' => 200]);

$products = [];
if (!$fm->isError($res)) {
    foreach ($res['result']['response']['data'] as $rec) {
        $f = $rec['fieldData'];

        $price      = ($f['価格']     !== '') ? (float)$f['価格']     : 0;
        $cost       = ($f['原価合計'] !== '') ? (float)$f['原価合計'] : 0;
        $cost_rate  = ($f['原価率']   !== '') ? (float)$f['原価率']   : 0;
        $gross_rate = ($f['粗利率']   !== '') ? (float)$f['粗利率']   : 0;
        $gross      = ($f['粗利']     !== '') ? (float)$f['粗利']     : 0;

        $products[] = [
            'recordId'   => $rec['recordId'],
            'id'         => $f['id'] ?? $rec['recordId'],
            'name'       => $f['商品名']   ?? '',
            'code'       => $f['商品コード'] ?? '',
            'category'   => $f['カテゴリー'] ?? '',
            'price'      => $price,
            'cost'       => $cost,
            'cost_rate'  => $cost_rate,
            'gross'      => $gross,
            'gross_rate' => $gross_rate,
        ];
    }
}

include 'header.php';
?>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    保存しました
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-box"></i> 商品一覧</h2>
    <div class="d-flex gap-2">
        <a href="export_products.php" class="btn btn-outline-success">
            <i class="bi bi-file-earmark-excel"></i> Excel出力
        </a>
        <a href="product_form.php" class="btn btn-success">
            <i class="bi bi-plus-lg"></i> 商品追加
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>商品名</th>
                    <th>商品コード</th>
                    <th class="text-end">販売価格</th>
                    <th class="text-end">原価合計</th>
                    <th class="text-center">原価率</th>
                    <th class="text-center">粗利率</th>
                    <th class="text-end">粗利益</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($products)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">データがありません</td>
                </tr>
            <?php else: ?>
                <?php foreach ($products as $p):
                    $rate_pct = round($p['cost_rate'] * 100, 1);
                    if ($rate_pct > 70)      $badge = 'bg-danger';
                    elseif ($rate_pct > 50)  $badge = 'bg-warning text-dark';
                    else                     $badge = 'bg-success';
                ?>
                <tr onclick="location.href='product_detail.php?id=<?= $p['recordId'] ?>'" style="cursor:pointer;">
                    <td class="fw-bold"><?= htmlspecialchars($p['name']) ?></td>
                    <td><code class="text-muted"><?= htmlspecialchars($p['code']) ?></code></td>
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
                    <td class="text-end">
                        <?= $p['gross'] != 0 ? '¥' . number_format($p['gross'], 0) : '—' ?>
                    </td>
                    <td onclick="event.stopPropagation()">
                        <a href="product_detail.php?id=<?= $p['recordId'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> 詳細
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>
