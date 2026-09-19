<?php
/**
 * export_products.php
 * 商品一覧をXLSX形式でエクスポート（外部ライブラリ不要）
 */
use fmRESTor\fmRESTor;
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/src/fmRESTor.php';
require_once 'fm_setting.php';

// ============================================================
// FileMakerからデータ取得
// ============================================================
$fm = new fmRESTor($host, $db, $layout_products, $api_master_user, $api_master_pass, array("allowInsecure" => true));
$res = $fm->getRecords(array('_limit' => 500));

$products = array();
if (!$fm->isError($res)) {
    foreach ($res['result']['response']['data'] as $rec) {
        $f = $rec['fieldData'];
        $price      = (float)($f['価格']      ?? 0);
        $cost       = (float)($f['原価合計']  ?? 0);
        $cost_rate  = (float)($f['原価率']    ?? 0);
        $gross      = (float)($f['粗利']      ?? 0);
        $gross_rate = (float)($f['粗利率']    ?? 0);
        $products[] = array(
            'name'        => $f['商品名']    ?? '',
            'code'        => $f['商品コード'] ?? '',
            'category'    => $f['カテゴリー'] ?? '',
            'price'       => $price,
            'cost'        => $cost,
            'cost_rate'   => $cost_rate,
            'gross'       => $gross,
            'gross_rate'  => $gross_rate,
        );
    }
}

// ============================================================
// XLSX生成（OpenXML形式をZIPで組み立て）
// ============================================================

$filename = '原価一覧_' . date('Ymd_His') . '.xlsx';

// ---- ヘルパー関数 ----
function xlsEsc(string $s): string {
    return htmlspecialchars($s, ENT_XML1, 'UTF-8');
}
function xlsNum(float $v, int $dec = 0): string {
    return $dec > 0 ? number_format($v, $dec, '.', '') : (string)(int)round($v);
}
// Excelの日付シリアル値（1900年基準）
function xlsDate(string $ymd): int {
    $base = mktime(0,0,0,1,1,1900);
    $d    = strtotime($ymd);
    return (int)(($d - $base) / 86400) + 2;
}
// セル参照 (col=1始まり, row=1始まり)
function cellRef(int $col, int $row): string {
    $c = '';
    while ($col > 0) {
        $col--;
        $c = chr(65 + ($col % 26)) . $c;
        $col = (int)($col / 26);
    }
    return $c . $row;
}

// ---- 共有文字列テーブル ----
$sharedStrings = array();
$sharedIdx     = array();
function ssIdx(string $s): int {
    global $sharedStrings, $sharedIdx;
    if (!isset($sharedIdx[$s])) {
        $sharedIdx[$s]    = count($sharedStrings);
        $sharedStrings[]  = $s;
    }
    return $sharedIdx[$s];
}

// ---- ワークシートのデータ行を構築 ----
$rows_xml = '';
$row = 1;

// ヘッダー行
$headers = array('商品名','商品コード','カテゴリー','販売価格','原価合計','原価率(%)','粗利益額','粗利益率(%)');
$cols_xml = '';
foreach ($headers as $ci => $h) {
    $ref = cellRef($ci + 1, $row);
    $si  = ssIdx($h);
    $cols_xml .= "<c r=\"{$ref}\" t=\"s\"><v>{$si}</v></c>";
}
$rows_xml .= "<row r=\"{$row}\">{$cols_xml}</row>";
$row++;

// データ行
foreach ($products as $p) {
    $cols_xml = '';
    $col = 1;

    // 商品名（文字列）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" t=\"s\"><v>" . ssIdx($p['name']) . "</v></c>";
    // 商品コード（文字列）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" t=\"s\"><v>" . ssIdx($p['code']) . "</v></c>";
    // カテゴリー（文字列）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" t=\"s\"><v>" . ssIdx($p['category']) . "</v></c>";
    // 販売価格（数値）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" s=\"1\"><v>" . xlsNum($p['price']) . "</v></c>";
    // 原価合計（数値）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" s=\"1\"><v>" . xlsNum($p['cost']) . "</v></c>";
    // 原価率（%表示 → 小数で渡してExcel側で%書式）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" s=\"2\"><v>" . number_format($p['cost_rate'], 6, '.', '') . "</v></c>";
    // 粗利益額（数値）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" s=\"1\"><v>" . xlsNum($p['gross']) . "</v></c>";
    // 粗利益率（%表示）
    $cols_xml .= "<c r=\"" . cellRef($col++, $row) . "\" s=\"2\"><v>" . number_format($p['gross_rate'], 6, '.', '') . "</v></c>";

    $rows_xml .= "<row r=\"{$row}\">{$cols_xml}</row>";
    $row++;
}

$total_rows = $row - 1;
$last_col   = 'H';
$sheet_range = "A1:{$last_col}{$total_rows}";

// ---- XMLパーツ生成 ----

// [Content_Types].xml
$content_types = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml"  ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml"
    ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml"
    ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/sharedStrings.xml"
    ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
  <Override PartName="/xl/styles.xml"
    ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>';

// _rels/.rels
$rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument"
    Target="xl/workbook.xml"/>
</Relationships>';

// xl/_rels/workbook.xml.rels
$workbook_rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet"
    Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings"
    Target="sharedStrings.xml"/>
  <Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles"
    Target="styles.xml"/>
</Relationships>';

// xl/workbook.xml
$workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
          xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="原価一覧" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>';

// xl/styles.xml
// s="0" = デフォルト, s="1" = 数値カンマ区切り, s="2" = パーセント
$styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts><font><sz val="11"/><name val="Meiryo"/></font>
         <font><sz val="11"/><name val="Meiryo"/><b/></font></fonts>
  <fills><fill><patternFill patternType="none"/></fill>
         <fill><patternFill patternType="gray125"/></fill>
         <fill><patternFill patternType="solid"><fgColor rgb="FF1B3A4B"/></patternFill></fill></fills>
  <borders><border><left/><right/><top/><bottom/><diagonal/></border></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs>
    <xf numFmtId="0"   fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="3"   fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="10"  fontId="0" fillId="0" borderId="0" xfId="0"/>
  </cellXfs>
</styleSheet>';

// xl/sharedStrings.xml
$ss_items = '';
foreach ($sharedStrings as $s) {
    $ss_items .= '<si><t xml:space="preserve">' . xlsEsc($s) . '</t></si>';
}
$shared_strings_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
     count="' . count($sharedStrings) . '" uniqueCount="' . count($sharedStrings) . '">'
     . $ss_items . '</sst>';

// xl/worksheets/sheet1.xml
$sheet_xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <sheetView workbookViewId="0" showGridLines="1">
    <pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/>
  </sheetView>
  <sheetFormatPr defaultRowHeight="15"/>
  <cols>
    <col min="1" max="1" width="28" customWidth="1"/>
    <col min="2" max="2" width="14" customWidth="1"/>
    <col min="3" max="3" width="14" customWidth="1"/>
    <col min="4" max="8" width="14" customWidth="1"/>
  </cols>
  <sheetData>' . $rows_xml . '</sheetData>
  <autoFilter ref="' . $sheet_range . '"/>
</worksheet>';

// ============================================================
// ZIPに詰めてダウンロード
// ============================================================
// メモリ上でZIPを作成
$zip_file = tempnam(sys_get_temp_dir(), 'xlsx_');
$zip = new ZipArchive();
$zip->open($zip_file, ZipArchive::OVERWRITE);

$zip->addFromString('[Content_Types].xml',           $content_types);
$zip->addFromString('_rels/.rels',                   $rels);
$zip->addFromString('xl/workbook.xml',               $workbook);
$zip->addFromString('xl/_rels/workbook.xml.rels',    $workbook_rels);
$zip->addFromString('xl/styles.xml',                 $styles);
$zip->addFromString('xl/sharedStrings.xml',          $shared_strings_xml);
$zip->addFromString('xl/worksheets/sheet1.xml',      $sheet_xml);
$zip->close();

// ダウンロードレスポンス
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($zip_file));
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');

readfile($zip_file);
unlink($zip_file);
exit();
