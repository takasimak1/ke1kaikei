<?php
/**
 * File: analytics.php
 * 収支分析（科目別円グラフ版）
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// --- 1. データ取得 ---
$limit = 1000;
$fmIncome = new fmRESTor($host, $db, 'Income_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resIncome = $fmIncome->getRecords(['_limit' => $limit]);

$fmExpense = new fmRESTor($host, $db, 'Expense_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resExpense = $fmExpense->getRecords(['_limit' => $limit]);

// 科目マスタも取得（IDを名前に変換するため）
$fmCat = new fmRESTor($host, $db, 'Category_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resCat = $fmCat->getRecords(['_limit' => 100]);

$cat_map = [];
if (!$fmCat->isError($resCat)) {
    foreach ($resCat['result']['response']['data'] as $c) {
        $cat_map[$c['fieldData']['id']] = $c['fieldData']['科目名'];
    }
}

// --- 2. 集計処理 (科目別) ---
$income_pie = [];
$expense_pie = [];

if (!$fmIncome->isError($resIncome)) {
    foreach ($resIncome['result']['response']['data'] as $rec) {
        $cid = $rec['fieldData']['科目ID'];
        $cname = isset($cat_map[$cid]) ? $cat_map[$cid] : "未分類(".$cid.")";
        $amt = (int)$rec['fieldData']['金額'];
        if (!isset($income_pie[$cname])) $income_pie[$cname] = 0;
        $income_pie[$cname] += $amt;
    }
}

if (!$fmExpense->isError($resExpense)) {
    foreach ($resExpense['result']['response']['data'] as $rec) {
        $cid = $rec['fieldData']['科目ID'];
        $cname = isset($cat_map[$cid]) ? $cat_map[$cid] : "未分類(".$cid.")";
        $amt = (int)$rec['fieldData']['金額'];
        if (!isset($expense_pie[$cname])) $expense_pie[$cname] = 0;
        $expense_pie[$cname] += $amt;
    }
}

include 'header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark fw-bold"><i class="bi bi-pie-chart-fill text-primary"></i> 科目別分析</h2>
        <a href="top.php" class="btn btn-outline-secondary btn-sm">戻る</a>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold border-0 pt-3 text-primary text-center">収入の内訳</div>
                <div class="card-body">
                    <div style="position: relative; height:300px;">
                        <canvas id="incomePieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-bold border-0 pt-3 text-danger text-center">支出の内訳</div>
                <div class="card-body">
                    <div style="position: relative; height:300px;">
                        <canvas id="expensePieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// 色のセット
const colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#ffc107', '#198754', '#20c997', '#0dcaf0'];

const options = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom' }
    }
};

// 収入円グラフ
new Chart(document.getElementById('incomePieChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_keys($income_pie)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($income_pie)) ?>,
            backgroundColor: colors
        }]
    },
    options: options
});

// 支出円グラフ
new Chart(document.getElementById('expensePieChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode(array_keys($expense_pie)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($expense_pie)) ?>,
            backgroundColor: colors
        }]
    },
    options: options
});
</script>

<?php include 'footer.php'; ?>