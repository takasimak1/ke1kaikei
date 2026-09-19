<?php
/**
 * product_detail.php
 * 商品詳細 + 原材料・包装資材の構成明細管理 + 原価サマリー
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: products_list.php');
    exit();
}

$error = '';

/**
 * ポータル行から指定フィールド値を取得するヘルパー
 * fmRESTor は "TableName::fieldName" 形式でキーを返すが
 * テーブル名が不明・可変でも末尾の fieldName で一致させる
 */
function pf(array $row, string $field): string {
    // 完全一致を優先
    if (isset($row[$field])) return (string)$row[$field];
    // "::fieldName" の末尾一致で探す
    foreach ($row as $key => $val) {
        if (substr($key, -(strlen($field) + 2)) === '::' . $field) {
            return (string)$val;
        }
        // フィールド名がそのままキーになっている場合
        if ($key === $field) return (string)$val;
    }
    return '';
}

// ============================================================
// FileMaker接続（Products_API）
// ============================================================
$fm = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, ["allowInsecure" => true]);

// レコード取得（パラメータなし→全ポータル自動取得）
$res = $fm->getRecord($id);

if ($fm->isError($res)) {
    $error = 'データ取得エラー: ' . ($res['result']['messages'][0]['message'] ?? '不明');
    $f = [];
    $portal_materials = [];
    $portal_packaging = [];
} else {
    $data    = $res['result']['response']['data'][0];
    $f       = $data['fieldData'];
    $portals = $data['portalData'] ?? [];

    // ポータルキー名確定（debug_portal.php で確認済み）
    // Product_Materials → 原材料構成明細
    // Packaging_Materials → 包装資材構成明細
    $portal_materials = $portals['Product_Materials']   ?? [];
    $portal_packaging = $portals['Packaging_Materials'] ?? [];
}

// ============================================================
// 材料マスター一覧（ドロップダウン用）
// ============================================================
$fm_mat = new fmRESTor($host, $db, $layout_materials, $api_master_user, $api_master_pass, ["allowInsecure" => true]);
$mat_res = $fm_mat->getRecords(['_limit' => 200]);
$materials_master = [];
if (!$fm_mat->isError($mat_res)) {
    foreach ($mat_res['result']['response']['data'] as $rec) {
        $mf = $rec['fieldData'];
        // id フィールドが空の場合は recordId を代用する
        $mat_id = (!empty($mf['id'])) ? $mf['id'] : $rec['recordId'];
        $materials_master[] = [
            'recordId'  => $rec['recordId'],
            'id'        => $mat_id,
            'name'      => $mf['材料名'],
            'code'      => $mf['材料コード'] ?? '',
            'unit_price'=> (float)($mf['単価'] ?? 0),
            'unit'      => $mf['単位'] ?? '',
        ];
    }
}

// ============================================================
// 包装資材マスター一覧（ドロップダウン用）
// ============================================================
$fm_pkg = new fmRESTor($host, $db, $layout_packaging_materials, $api_master_user, $api_master_pass, ["allowInsecure" => true]);
$pkg_res = $fm_pkg->getRecords(['_limit' => 200]);
$packaging_master = [];
if (!$fm_pkg->isError($pkg_res)) {
    foreach ($pkg_res['result']['response']['data'] as $rec) {
        $pf = $rec['fieldData'];
        $pkg_id = (!empty($pf['id'])) ? $pf['id'] : $rec['recordId'];
        $packaging_master[] = [
            'recordId'  => $rec['recordId'],
            'id'        => $pkg_id,
            'name'      => $pf['資材名'],
            'unit_price'=> (float)($pf['単価'] ?? 0),
            'unit'      => $pf['単位'] ?? '',
        ];
    }
}

include 'header.php';

// フラッシュエラー表示（登録失敗時のデバッグメッセージ）
if (!empty($_SESSION['flash_error'])) {
    echo '<div class="alert alert-danger"><strong>エラー:</strong> ' . $_SESSION['flash_error'] . '</div>';
    unset($_SESSION['flash_error']);
}
?>

<?php if ($error): ?>
<div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<!-- ============================================================
     商品ヘッダー情報
============================================================ -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="products_list.php">商品一覧</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($f['商品名'] ?? '') ?></li>
            </ol>
        </nav>
        <h2 class="mb-0"><?= htmlspecialchars($f['商品名'] ?? '') ?>
            <small class="text-muted fs-6 ms-2"><?= htmlspecialchars($f['商品コード'] ?? '') ?></small>
        </h2>
    </div>
    <a href="product_form.php?edit=<?= $id ?>" class="btn btn-outline-secondary">
        <i class="bi bi-pencil"></i> 商品情報を編集
    </a>
</div>

<!-- ============================================================
     原価サマリーバー
============================================================ -->
<?php
$price     = (float)($f['価格']      ?? 0);
$total_cost= (float)($f['原価合計']  ?? 0);
$cost_rate = (float)($f['原価率']    ?? 0);   // FileMaker側は小数（0.35 = 35%）
$gross     = (float)($f['粗利']      ?? 0);
$gross_rate= (float)($f['粗利率']    ?? 0);

$rate_pct  = round($cost_rate * 100, 1);
$gross_pct = round($gross_rate * 100, 1);

if ($rate_pct > 70)      $rate_color = 'text-danger';
elseif ($rate_pct > 50)  $rate_color = 'text-warning';
else                     $rate_color = 'text-success';
?>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card text-center h-100 shadow-sm">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">販売価格</div>
                <div class="fs-4 fw-bold">¥<?= number_format($price) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100 shadow-sm">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">原価合計</div>
                <div class="fs-4 fw-bold">¥<?= number_format($total_cost, 0) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100 shadow-sm">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">原価率</div>
                <div class="fs-4 fw-bold <?= $rate_color ?>">
                    <?= $price > 0 ? $rate_pct . '%' : '—' ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card text-center h-100 shadow-sm">
            <div class="card-body py-3">
                <div class="text-muted small mb-1">粗利率</div>
                <div class="fs-4 fw-bold text-primary">
                    <?= $price > 0 ? $gross_pct . '%' : '—' ?>
                </div>
                <div class="text-muted small">粗利 ¥<?= number_format($gross, 0) ?></div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================================
     販売価格編集
============================================================ -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">
        <i class="bi bi-tag"></i> 販売価格
    </div>
    <div class="card-body">
        <form method="POST" action="product_price_update.php">
            <input type="hidden" name="record_id" value="<?= $id ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label">販売価格（税込）</label>
                    <div class="input-group">
                        <span class="input-group-text">¥</span>
                        <input type="number" name="price_tax_inc" class="form-control"
                               value="<?= htmlspecialchars($f['価格'] ?? '') ?>" placeholder="0">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">販売価格（税抜）※ 原価計算に使用</label>
                    <div class="input-group">
                        <span class="input-group-text">¥</span>
                        <input type="number" name="price" class="form-control"
                               value="<?= htmlspecialchars($f['価格'] ?? '') ?>" placeholder="0">
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-save"></i> 更新
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ============================================================
     原材料構成明細
============================================================ -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-bezier"></i> 原材料</span>
        <button class="btn btn-sm btn-success" data-bs-toggle="collapse" data-bs-target="#addMaterialForm">
            <i class="bi bi-plus-lg"></i> 追加
        </button>
    </div>

    <!-- 追加フォーム -->
    <div class="collapse" id="addMaterialForm">
        <div class="card-body border-bottom bg-light">
            <form method="POST" action="product_material_create.php" id="matAddForm">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars(!empty($f['id']) ? $f['id'] : $id) ?>">
                <input type="hidden" name="redirect_id" value="<?= $id ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">原材料を選択</label>
                        <select name="material_id" id="matSelect" class="form-select" required onchange="fillMatPrice(this)">
                            <option value="">— 選択してください —</option>
                            <?php foreach ($materials_master as $m): ?>
                            <option value="<?= htmlspecialchars($m['id']) ?>"
                                    data-price="<?= $m['unit_price'] ?>"
                                    data-unit="<?= htmlspecialchars($m['unit']) ?>">
                                <?= htmlspecialchars($m['name']) ?>
                                <?= $m['code'] ? '（' . htmlspecialchars($m['code']) . '）' : '' ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">使用量</label>
                        <div class="input-group">
                            <input type="number" step="0.001" name="quantity" id="matQty"
                                   class="form-control" placeholder="0" required oninput="calcMatCost()">
                            <span class="input-group-text" id="matUnit">—</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">単価（自動）</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="number" step="0.01" name="unit_price" id="matPrice"
                                   class="form-control" placeholder="0" readonly>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">原価（自動）</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="text" id="matCost" class="form-control bg-light" readonly placeholder="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-check-lg"></i> 登録
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 一覧テーブル -->
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>材料名</th>
                    <th class="text-end">使用量</th>
                    <th class="text-end">単価</th>
                    <th class="text-end">原価</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($portal_materials)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                        原材料が未登録です
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($portal_materials as $m):
                    // 確定済みキー名: Product_Materials::フィールド名
                    $m_id    = $m['Product_Materials::material_id'] ?? '';
                    $m_qty   = (float)($m['Product_Materials::使用量'] ?? 0);
                    $m_price = (float)($m['Product_Materials::単価']   ?? 0);
                    $m_cost  = (float)($m['Product_Materials::原価']   ?? 0);
                    // 材料名はマスターから引く（material_id で照合）
                    $mat_name = '—';
                    foreach ($materials_master as $mm) {
                        if ($mm['id'] === $m_id) { $mat_name = $mm['name']; break; }
                    }
                    // 削除URL: product_id + material_id で検索削除
                    $product_uuid = !empty($f['id']) ? $f['id'] : $id;
                    $del_url = 'delete_material.php?product_id=' . urlencode($product_uuid)
                             . '&material_id=' . urlencode($m_id)
                             . '&redirect=' . urlencode('product_detail.php?id=' . $id);
                ?>
                <tr>
                    <td><?= htmlspecialchars($mat_name) ?></td>
                    <td class="text-end"><?= number_format($m_qty, 3) ?></td>
                    <td class="text-end">¥<?= number_format($m_price, 2) ?></td>
                    <td class="text-end fw-bold">¥<?= number_format($m_cost, 0) ?></td>
                    <td class="text-end">
                        <a href="<?= $del_url ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('この原材料を削除しますか？')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ============================================================
     包装資材構成明細
============================================================ -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold"><i class="bi bi-box-seam"></i> 包装資材</span>
        <button class="btn btn-sm btn-success" data-bs-toggle="collapse" data-bs-target="#addPackagingForm">
            <i class="bi bi-plus-lg"></i> 追加
        </button>
    </div>

    <!-- 追加フォーム -->
    <div class="collapse" id="addPackagingForm">
        <div class="card-body border-bottom bg-light">
            <form method="POST" action="product_packaging_create.php">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars(!empty($f['id']) ? $f['id'] : $id) ?>">
                <input type="hidden" name="redirect_id" value="<?= $id ?>">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">包装資材を選択</label>
                        <select name="packaging_id" id="pkgSelect" class="form-select" required onchange="fillPkgPrice(this)">
                            <option value="">— 選択してください —</option>
                            <?php foreach ($packaging_master as $p): ?>
                            <option value="<?= htmlspecialchars($p['id']) ?>"
                                    data-price="<?= $p['unit_price'] ?>"
                                    data-unit="<?= htmlspecialchars($p['unit']) ?>">
                                <?= htmlspecialchars($p['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">使用数</label>
                        <div class="input-group">
                            <input type="number" step="1" name="quantity" id="pkgQty"
                                   class="form-control" placeholder="0" required oninput="calcPkgCost()">
                            <span class="input-group-text" id="pkgUnit">—</span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">単価（自動）</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="number" step="0.01" name="unit_price" id="pkgPrice"
                                   class="form-control" placeholder="0" readonly>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">原価（自動）</label>
                        <div class="input-group">
                            <span class="input-group-text">¥</span>
                            <input type="text" id="pkgCost" class="form-control bg-light" readonly placeholder="0">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-check-lg"></i> 登録
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 一覧テーブル -->
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>資材名</th>
                    <th class="text-end">使用数</th>
                    <th class="text-end">単価</th>
                    <th class="text-end">原価</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($portal_packaging)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-3">
                        包装資材が未登録です
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($portal_packaging as $p):
                    // 確定済みキー名（FileMakerレイアウト更新後）
                    $pkg_name    = $p['Packaging_Materials::資材名']       ?? '—';
                    $p_qty       = (float)($p['Product_Packaging::使用数'] ?? 0);
                    $p_price     = (float)($p['Packaging_Materials::単価'] ?? 0);
                    $p_cost      = (float)($p['Product_Packaging::原価']   ?? 0);
                    // ポータル行から packaging_id（UUID）を特定する
                    // Packaging_Materialsポータルの recordId = Packaging_Materialsテーブルのrecordid
                    // packaging_masterから recordId が一致するものを探してUUIDを取得
                    $pkg_master_record_id = $p['recordId'];
                    $packaging_uuid = '';
                    foreach ($packaging_master as $pm) {
                        if ((string)$pm['recordId'] === (string)$pkg_master_record_id) {
                            $packaging_uuid = $pm['id'];
                            break;
                        }
                    }
                    $product_uuid = !empty($f['id']) ? $f['id'] : $id;
                    $del_url = 'delete_packaging.php?product_id=' . urlencode($product_uuid)
                             . '&packaging_id=' . urlencode($packaging_uuid)
                             . '&redirect=' . urlencode('product_detail.php?id=' . $id);
                ?>
                <tr>
                    <td><?= htmlspecialchars($pkg_name) ?></td>
                    <td class="text-end"><?= number_format($p_qty) ?></td>
                    <td class="text-end">¥<?= number_format($p_price, 2) ?></td>
                    <td class="text-end fw-bold">¥<?= number_format($p_cost, 0) ?></td>
                    <td class="text-end">
                        <a href="<?= $del_url ?>"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('この包装資材を削除しますか？')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<a href="products_list.php" class="btn btn-secondary mb-4">
    <i class="bi bi-arrow-left"></i> 商品一覧へ戻る
</a>

<script>
// ---- 原材料フォーム ----
function fillMatPrice(sel) {
    const opt = sel.options[sel.selectedIndex];
    const price = opt.dataset.price || 0;
    const unit  = opt.dataset.unit  || '—';
    document.getElementById('matPrice').value = price;
    document.getElementById('matUnit').textContent  = unit;
    calcMatCost();
}
function calcMatCost() {
    const qty   = parseFloat(document.getElementById('matQty').value)   || 0;
    const price = parseFloat(document.getElementById('matPrice').value) || 0;
    document.getElementById('matCost').value = Math.round(qty * price * 100) / 100;
}

// ---- 包装資材フォーム ----
function fillPkgPrice(sel) {
    const opt = sel.options[sel.selectedIndex];
    const price = opt.dataset.price || 0;
    const unit  = opt.dataset.unit  || '—';
    document.getElementById('pkgPrice').value = price;
    document.getElementById('pkgUnit').textContent  = unit;
    calcPkgCost();
}
function calcPkgCost() {
    const qty   = parseFloat(document.getElementById('pkgQty').value)   || 0;
    const price = parseFloat(document.getElementById('pkgPrice').value) || 0;
    document.getElementById('pkgCost').value = Math.round(qty * price * 100) / 100;
}
</script>

<?php include 'footer.php'; ?>
