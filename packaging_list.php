<?php
/**
 * packaging_list.php
 * 包装資材マスター一覧
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$fm = new fmRESTor($host, $db, $layout_packaging_materials, $api_master_user, $api_master_pass, ["allowInsecure" => true]);
$res = $fm->getRecords(['_limit' => 200]);

$items = [];
if (!$fm->isError($res)) {
    foreach ($res['result']['response']['data'] as $rec) {
        $f = $rec['fieldData'];
        $items[] = [
            'recordId'   => $rec['recordId'],
            'id'         => $f['id'],
            'name'       => $f['資材名'],
            'unit_price' => (float)($f['単価'] ?? 0),
            'unit'       => $f['単位'] ?? '',
            'updated_at' => $f['更新日'] ?? '',
        ];
    }
}

include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-box-seam"></i> 包装資材マスター</h2>
    <a href="packaging_create.php" class="btn btn-success">
        <i class="bi bi-plus-lg"></i> 包装資材追加
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>資材名</th>
                    <th class="text-end">単価（円）</th>
                    <th>単位</th>
                    <th>更新日</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">データがありません</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                <tr>
                    <td class="fw-bold"><?= htmlspecialchars($item['name']) ?></td>
                    <td class="text-end">¥<?= number_format($item['unit_price'], 2) ?></td>
                    <td><?= htmlspecialchars($item['unit']) ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($item['updated_at']) ?></td>
                    <td class="text-end">
                        <a href="packaging_edit.php?id=<?= $item['recordId'] ?>" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="delete_record.php?layout=<?= urlencode($layout_packaging_materials) ?>&id=<?= $item['recordId'] ?>&redirect=packaging_list.php"
                           class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('「<?= htmlspecialchars($item['name']) ?>」を削除しますか？')">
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
