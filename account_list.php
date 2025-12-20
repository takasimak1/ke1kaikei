<?php
/**
 * File: account_list.php
 * 会計データ履歴一覧（検索・削除機能付き）
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// 検索パラメータの取得
$search_month = isset($_GET['search_month']) ? $_GET['search_month'] : date('Y-m');

// 1. 収入・支出データの取得
$fmIncome = new fmRESTor($host, $db, 'Income_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resultIncome = $fmIncome->getRecords(['_limit' => 100]);

$fmExpense = new fmRESTor($host, $db, 'Expense_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resultExpense = $fmExpense->getRecords(['_limit' => 100]);

$records = [];
$total_income = 0;
$total_expense = 0;

// フィルタリング関数（選択された年月と一致するかチェック）
function is_match_month($date_str, $target_month) {
    // FMの日付(2025/12/21)から YYYY-MM を抽出
    return (substr(str_replace('/', '-', $date_str), 0, 7) === $target_month);
}

// 収入データ
if (!$fmIncome->isError($resultIncome)) {
    foreach ($resultIncome['result']['response']['data'] as $rec) {
        if (!$search_month || is_match_month($rec['fieldData']['日付'], $search_month)) {
            $rec['type'] = 'income';
            $records[] = $rec;
        }
    }
}

// 支出データ
if (!$fmExpense->isError($resultExpense)) {
    foreach ($resultExpense['result']['response']['data'] as $rec) {
        if (!$search_month || is_match_month($rec['fieldData']['日付'], $search_month)) {
            $rec['type'] = 'expense';
            $records[] = $rec;
        }
    }
}

// 日付で並び替え
usort($records, function($a, $b) {
    return strcmp($b['fieldData']['日付'], $a['fieldData']['日付']);
});

include 'header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary fw-bold mb-0"><i class="bi bi-list-ul"></i> 入出金履歴</h2>
        <div class="btn-group">
            <a href="income_entry.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-plus-lg"></i> 収入</a>
            <a href="expense_entry.php" class="btn btn-outline-danger btn-sm"><i class="bi bi-dash-lg"></i> 支出</a>
        </div>
    </div>

    <div class="card bg-light border-0 mb-4">
        <div class="card-body">
            <form method="get" class="row g-2 align-items-center">
                <div class="col-auto">
                    <label class="form-label mb-0 small fw-bold text-secondary">表示月：</label>
                </div>
                <div class="col-auto">
                    <input type="month" name="search_month" class="form-control form-control-sm" value="<?= htmlspecialchars($search_month) ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-dark btn-sm">表示</button>
                    <a href="account_list.php?search_month=" class="btn btn-link btn-sm text-decoration-none text-secondary">全件</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>区分</th>
                        <th>日付</th>
                        <th>摘要</th>
                        <th class="text-end">金額</th>
                        <th class="text-center">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">該当するデータはありません</td></tr>
                    <?php else: ?>
                        <?php foreach ($records as $record): 
                            $fields = $record['fieldData'];
                            $isIncome = ($record['type'] === 'income');
                            if ($isIncome) { $total_income += (int)$fields['金額']; } 
                            else { $total_expense += (int)$fields['金額']; }
                        ?>
                            <tr>
                                <td><span class="badge <?= $isIncome ? 'bg-primary' : 'bg-danger' ?>"><?= $isIncome ? '収入' : '支出' ?></span></td>
                                <td class="small"><?= htmlspecialchars($fields['日付']) ?></td>
                                <td><?= htmlspecialchars($fields['適用']) ?></td>
                                <td class="text-end fw-bold <?= $isIncome ? 'text-primary' : 'text-danger' ?>">
                                    <?= $isIncome ? '' : '-' ?>¥<?= number_format($fields['金額']) ?>
                                </td>
                                <td class="text-center">
                                    <a href="delete_record.php?id=<?= $record['recordId'] ?>&type=<?= $record['type'] ?>" 
                                       class="btn btn-outline-secondary btn-sm border-0" 
                                       onclick="return confirm('このデータを削除してもよろしいですか？');">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end small text-muted">収支残高</td>
                        <td class="text-end" style="font-size: 1.1rem;">
                            <span class="<?= ($total_income - $total_expense >= 0) ? 'text-primary' : 'text-danger' ?>">
                                ¥<?= number_format($total_income - $total_expense) ?>
                            </span>
                        </td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>