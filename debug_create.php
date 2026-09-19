<?php
session_start();
use fmRESTor\fmRESTor;
require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$id = $_GET['id'] ?? 1;
$fm = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, array("allowInsecure" => true));
$res = $fm->getRecord($id);
?>
<!DOCTYPE html>
<html lang="ja"><head><meta charset="UTF-8"><title>ポータルデバッグ</title>
<style>body{font-family:sans-serif;padding:20px}pre{background:#f4f4f4;padding:12px;overflow:auto;font-size:12px}
table{border-collapse:collapse}th,td{border:1px solid #ccc;padding:5px 10px;font-size:12px}th{background:#ddd}</style>
</head><body>
<h2>ポータルキー名デバッグ (id=<?= (int)$id ?>)</h2>
<?php if ($fm->isError($res)): ?>
<p style="color:red">エラー: <?= htmlspecialchars($res['result']['messages'][0]['message'] ?? '不明') ?></p>
<?php else:
    $data = $res['result']['response']['data'][0];
    $portals = $data['portalData'] ?? [];
?>
<h3>portalData のキー名一覧</h3>
<ul>
<?php foreach ($portals as $key => $rows): ?>
<li><strong><?= htmlspecialchars($key) ?></strong>: <?= count($rows) ?>行</li>
<?php endforeach; ?>
</ul>

<?php foreach ($portals as $key => $rows): ?>
<h3>ポータル: <?= htmlspecialchars($key) ?></h3>
<?php if (empty($rows)): ?>
<p style="color:#888">データなし</p>
<?php else: ?>
<table>
<tr><?php foreach (array_keys($rows[0]) as $k): ?><th><?= htmlspecialchars($k) ?></th><?php endforeach; ?></tr>
<?php foreach ($rows as $row): ?>
<tr><?php foreach ($row as $v): ?><td><?= htmlspecialchars((string)$v) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
<?php endforeach; ?>

<h3>fieldData（主要フィールドのみ）</h3>
<table>
<?php
$show = ['商品名','id','価格','原価合計','原価率','粗利','粗利率'];
foreach ($show as $k):
    if (isset($data['fieldData'][$k])):
?>
<tr><td><strong><?= htmlspecialchars($k) ?></strong></td><td><?= htmlspecialchars((string)$data['fieldData'][$k]) ?></td></tr>
<?php endif; endforeach; ?>
</table>
<?php endif; ?>

<hr>
<p>他の商品ID: <?php for($i=1;$i<=5;$i++): ?><a href="?id=<?=$i?>"><?=$i?></a> <?php endfor; ?></p>
</body></html>
