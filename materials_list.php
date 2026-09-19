<?php
/**
 * materials_list.php
 * 原材料マスター一覧
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$fm = new fmRESTor($host, $db, $layout_materials, $api_master_user, $api_master_pass, ["allowInsecure" => true]);
$res = $fm->getRecords(['_limit' => 200, '_sort' => json_encode([["fieldName"=>"材料名","sortOrder"=>"ascend"]])]);

$materials = [];
if (!$fm->isError($res)) {
    foreach ($res['result']['response']['data'] as $rec) {
        $f = $rec['fieldData'];
        $materials[] = [
            'recordId'   => $rec['recordId'],
            'id'         => $f['id'],
            'name'       => $f['材料名'],
            'code'       => $f['材料コード'] ?? '',
            'unit_price' => (float)($f['単価'] ?? 0),
            'unit'       => $f['単位'] ?? '',
            'supplier'   => $f['仕入先'] ?? '',
            'note'       => $f['備考'] ?? '',
            'updated_at' => $f['更新日'] ?? '',
        ];
    }
}

include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-bezier"></i> 原材料マスター</h2>
    <a href="material_create.php" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> 原材料追加
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>材料名</th>
                    <th>材料コード</th>
                    <th>仕入先</th>
                    <th class="text-end">単価（円）</th>
                    <th>単位</th>
                    <th>更新日</th>
                    <th>備考</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($materials)): ?>
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">データがありません</td>
                </tr>
            <?php else: ?>
                <?php foreach ($materials as $m): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($m['name']) ?></td>
                    <td><code><?= htmlspecialchars($m['code']) ?></code></td>
                    <td><?= htmlspecialchars($m['supplier']) ?></td>
                    <td class="text-end">¥<?= number_format($m['unit_price'], 2) ?></td>
                    <td><?= htmlspecialchars($m['unit']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($m['updated_at']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($m['note']) ?></td>
                    <td class="text-end">
                        <a href="material_edit.php?id=<?= $m['recordId'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="delete_record.php?layout=<?= urlencode($layout_materials) ?>&id=<?= $m['recordId'] ?>&redirect=materials_list.php"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('「<?= htmlspecialchars($m['name']) ?>」を削除しますか？')">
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

<?php include 'footer.php'; ?>
