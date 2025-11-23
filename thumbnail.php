<?php
// thumbnail.php
$url = $_GET['url'] ?? '';
if (!$url) exit;

// 画像データ取得（FileMakerのURLは認証が必要な場合も）
$imageData = file_get_contents($url);
if (!$imageData) exit;

$tempFile = tempnam(sys_get_temp_dir(), 'img_');
file_put_contents($tempFile, $imageData);

$src = imagecreatefromstring(file_get_contents($tempFile));
$thumbWidth = 300;
$thumbHeight = 300;
$width = imagesx($src);
$height = imagesy($src);

// アスペクト比維持（オプション）
$ratio = min($thumbWidth / $width, $thumbHeight / $height);
$newWidth = (int)($width * $ratio);
$newHeight = (int)($height * $ratio);

$thumb = imagecreatetruecolor($newWidth, $newHeight);
imagecopyresampled($thumb, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

// 出力
header('Content-Type: image/jpeg');
imagejpeg($thumb);

// クリーンアップ
imagedestroy($src);
imagedestroy($thumb);
unlink($tempFile);
?>