<?php
session_start(); // セッション開始
include 'header.php';
/*
$categories = [
    "Ｂスキンケア", "ＳＰ・ＣＤ", "Ｖ・ミネラル", "コンタクト", "スタイリン他", "その他", "その他目薬", "ダイエット", "タイツ", "ハブラシ", "バランス栄養", "ハンドソープ", "ビタミン他", "プラスター剤", "ベビーフード", "ベビー用ストロー", "ボディＬ・Ｃ", "ホワイトエマルジョン", "ラップホイル", "衣料洗剤", "育毛養毛", "一般用目薬", "化粧水", "解熱鎮痛剤", "乾燥肌治療薬", "漢方薬", "義歯用品", "灸・磁気", "強心婦人小児", "健康飲料", "口臭ケア", "歯間清掃具", "歯磨き", "湿疹・かぶれ", "授乳離乳用品", "消炎鎮痛塗布", "消毒化膿止め", "水虫薬", "石鹸ボディＳ", "洗眼薬", "洗顔メイク落", "総合感冒薬", "中高年用目薬", "虫除け虫刺れ", "鼻炎治療薬", "部屋用", "風呂用洗剤", "便秘薬", "涙液型目薬", "燻煙剤"
];
*/

$categories = [
"DIY・ガーデン","ギフト","その他","ペット用品","ベビー＆キッズ","メロピデ要塞","ようかん","医薬品","衛生医療","化粧品","家電","介護","健康食品","食品","水・飲料","草神","日用品","法器","木の実"
];
?>

<div class="container mt-5">
    <h2 class="text-center text-primary">カテゴリー選択</h2>
    <div class="category-buttons text-center mt-4">
        <?php foreach ($categories as $category): ?>
            <a href="products_list.php?search_category=カテゴリー&search_query=<?= urlencode($category) ?>" class="btn btn-cute m-2">
                <?= htmlspecialchars($category) ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
