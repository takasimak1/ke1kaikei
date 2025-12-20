<?php
/**
 * File: top.php
 * 会計システム ダッシュボード（リアルグラフ反映版）
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// --- 1. グラフ用データの取得と集計 ---
$limit = 500;
$fmIncome = new fmRESTor($host, $db, 'Income_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resIncome = $fmIncome->getRecords(['_limit' => $limit]);

$fmExpense = new fmRESTor($host, $db, 'Expense_API', $api_master_user, $api_master_pass, array("allowInsecure" => true));
$resExpense = $fmExpense->getRecords(['_limit' => $limit]);

$monthly_data = [];

// 収入集計
if (!$fmIncome->isError($resIncome)) {
    foreach ($resIncome['result']['response']['data'] as $rec) {
        $date = str_replace('/', '-', $rec['fieldData']['日付']);
        $m = substr($date, 0, 7); // YYYY-MM
        if (!isset($monthly_data[$m])) $monthly_data[$m] = ['in' => 0, 'out' => 0];
        $monthly_data[$m]['in'] += (int)$rec['fieldData']['金額'];
    }
}

// 支出集計
if (!$fmExpense->isError($resExpense)) {
    foreach ($resExpense['result']['response']['data'] as $rec) {
        $date = str_replace('/', '-', $rec['fieldData']['日付']);
        $m = substr($date, 0, 7);
        if (!isset($monthly_data[$m])) $monthly_data[$m] = ['in' => 0, 'out' => 0];
        $monthly_data[$m]['out'] += (int)$rec['fieldData']['金額'];
    }
}

// 時系列に並べて直近3ヶ月分に絞る
ksort($monthly_data);
$recent_data = array_slice($monthly_data, -3); // 最新の3ヶ月を取得

$labels = array_keys($recent_data);
$in_values = array_values(array_column($recent_data, 'in'));
$out_values = array_values(array_column($recent_data, 'out'));

include 'header.php';

// メニュー項目の定義
$menus = [
    ["収入登録", "income_entry.php", "bi-plus-circle-fill", "売上や入金の入力"],
    ["支出登録", "expense_entry.php", "bi-dash-circle-fill", "経費や支払の入力"],
    ["データ一覧", "account_list.php", "bi-list-ul", "履歴の確認・修正"],
    ["月次集計", "monthly_report.php", "bi-table", "月ごとの収支一覧"],
    ["分析グラフ", "analytics.php", "bi-pie-chart-fill", "科目別内訳の可視化"],
    ["科目マスタ", "category_master.php", "bi-tags-fill", "勘定科目の設定"]
];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col text-center">
            <h2 class="text-primary fw-bold">会計ダッシュボード</h2>
            <p class="text-muted small">こんにちは、<strong><?= htmlspecialchars($_SESSION['user']) ?></strong> さん。</p>
        </div>
    </div>

    <div class="row mb-5 justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-3">
                <div class="card-title mb-3 fw-bold text-secondary small text-center">直近3ヶ月の収支推移</div>
                <canvas id="dashboardChart" style="max-height: 220px;"></canvas>
            </div>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 g-3 justify-content-center">
        <?php foreach ($menus as $menu): ?>
            <div class="col">
                <a href="<?= $menu[1] ?>" class="text-decoration-none">
                    <div class="card h-100 shadow-sm border-0 btn-animated p-2 text-center">
                        <div class="card-body">
                            <i class="bi <?= $menu[2] ?> text-primary" style="font-size: 2rem;"></i>
                            <h6 class="card-title mt-2 fw-bold text-dark"><?= $menu[0] ?></h6>
                            <p class="card-text text-secondary d-none d-md-block" style="font-size: 0.75rem;"><?= $menu[3] ?></p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-5">
        <a href="logout.php" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-right"></i> ログアウト
        </a>
    </div>
</div>

<script>
const ctx = document.getElementById('dashboardChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels) ?>,
        datasets: [{
            label: '収入',
            data: <?= json_encode($in_values) ?>,
            backgroundColor: 'rgba(13, 110, 253, 0.6)',
            borderRadius: 5
        }, {
            label: '支出',
            data: <?= json_encode($out_values) ?>,
            backgroundColor: 'rgba(220, 53, 69, 0.6)',
            borderRadius: 5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<style>
.btn-animated { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.btn-animated:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
}
.card { background: #ffffff; }
</style>

<?php include 'footer.php'; ?>