<?php
/**
 * File: monthly_report.php
 * 月次集計レポート
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// データの取得
$fmIncome = new fmRESTor($host, $db, 'Income_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resultIncome = $fmIncome->getRecords(['_limit' => 500]); // 集計のため多めに取得

$fmExpense = new fmRESTor($host, $db, 'Expense_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resultExpense = $fmExpense->getRecords(['_limit' => 500]);

$monthly_data = [];

// 収入データの集計
if (!$fmIncome->isError($resultIncome)) {
    foreach ($resultIncome['result']['response']['data'] as $rec) {
        $date = str_replace('/', '-', $rec['fieldData']['日付']);
        $month = substr($date, 0, 7); // "2025-12" 形式
        if (!isset($monthly_data[$month])) {
            $monthly_data[$month] = ['income' => 0, 'expense' => 0];
        }
        $monthly_data[$month]['income'] += (int)$rec['fieldData']['金額'];
    }
}

// 支出データの集計
if (!$fmExpense->isError($resultExpense)) {
    foreach ($resultExpense['result']['response']['data'] as $rec) {
        $date = str_replace('/', '-', $rec['fieldData']['日付']);
        $month = substr($date, 0, 7);
        if (!isset($monthly_data[$month])) {
            $monthly_data[$month] = ['income' => 0, 'expense' => 0];
        }
        $monthly_data[$month]['expense'] += (int)$rec['fieldData']['金額'];
    }
}

// 月順（降順）に並び替え
krsort($monthly_data);

include 'header.php';
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark fw-bold"><i class="bi bi-graph-up-arrow text-success"></i> 月次集計レポート</h2>
        <a href="account_list.php" class="btn btn-outline-primary btn-sm">明細一覧へ</a>
    </div>

    <div class="row">
        <?php foreach ($monthly_data as $month => $data): 
            $profit = $data['income'] - $data['expense'];
            $profit_class = ($profit >= 0) ? 'text-primary' : 'text-danger';
        ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white fw-bold border-0 pt-3">
                        <span style="font-size: 1.2rem;"><?= htmlspecialchars($month) ?></span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">収入合計</span>
                            <span class="fw-bold text-primary">¥<?= number_format($data['income']) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted small">支出合計</span>
                            <span class="fw-bold text-danger">¥<?= number_format($data['expense']) ?></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="fw-bold">収支差引</span>
                            <span class="fw-bold <?= $profit_class ?>" style="font-size: 1.1rem;">
                                ¥<?= number_format($profit) ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-light border-0 text-center">
                        <a href="account_list.php?search_month=<?= $month ?>" class="btn btn-sm btn-link text-decoration-none">
                            この月の明細を見る
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if (empty($monthly_data)): ?>
        <div class="alert alert-info text-center">データがありません。</div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>