<?php
/**
 * File: category_master.php
 * 科目マスタ管理
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

$fm = new fmRESTor($host, $db, 'Category_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));

$message = "";

// --- 新規登録処理 ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $parameters = [
        "fieldData" => [
            "区分"   => $_POST['type'],
            "科目名" => $_POST['name'],
            "並び順" => $_POST['sort'],
            "使用フラグ" => 1
        ]
    ];
    $result = $fm->createRecord($parameters);
    if (!$fm->isError($result)) {
        $message = "科目を追加しました。";
    }
}

// --- データ取得 ---
$params = [
    '_sort' => json_encode([['fieldName' => '区分', 'sortOrder' => 'ascend'], ['fieldName' => '並び順', 'sortOrder' => 'ascend']])
];
$result = $fm->getRecords($params);
$categories = [];
if (!$fm->isError($result)) {
    $categories = $result['result']['response']['data'];
}

include 'header.php';
?>

<div class="container mt-4">
    <h2 class="text-primary fw-bold mb-4"><i class="bi bi-tags-fill"></i> 科目マスタ管理</h2>

    <?php if ($message): ?>
        <div class="alert alert-success"><?= $message ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white">新規科目追加</div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-3">
                            <label class="small fw-bold">区分</label>
                            <select name="type" class="form-select" required>
                                <option value="収入">収入</option>
                                <option value="支出">支出</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">科目名</label>
                            <input type="text" name="name" class="form-control" placeholder="例：売上" required>
                        </div>
                        <div class="mb-3">
                            <label class="small fw-bold">並び順</label>
                            <input type="number" name="sort" class="form-control" value="10">
                        </div>
                        <button type="submit" name="add_category" class="btn btn-primary w-100">登録</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>区分</th>
                            <th>科目ID</th>
                            <th>科目名</th>
                            <th>並び順</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat): $f = $cat['fieldData']; ?>
                            <tr>
                                <td><span class="badge <?= $f['区分'] == '収入' ? 'bg-primary' : 'bg-danger' ?>"><?= $f['区分'] ?></span></td>
                                <td><?= $f['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($f['科目名']) ?></td>
                                <td><?= $f['並び順'] ?></td>
                                <td>
                                    <a href="delete_category.php?id=<?= $cat['recordId'] ?>" class="text-danger" onclick="return confirm('削除しますか？');"><i class="bi bi-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>