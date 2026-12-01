<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

$studentName = trim(strip_tags($_GET["student-name"] ?? " "));
$studentGroup = trim(strip_tags($_GET["student-group"] ?? "ПРИм-121"));
$teacherName = trim(strip_tags($_GET["teacher-name"] ?? " "));
$teacherGroup = trim(strip_tags($_GET["teacher-group"] ?? " "));
$discipline = trim(strip_tags($_GET["discipline"] ?? " "));
$workNumber = intval($_GET["work-number"] ?? 1);
$city = trim(strip_tags($_GET["city"] ?? "Владимир"));
$year = intval($_GET["year"] ?? date('Y'));

$root = str_replace('\\', '/', dirname(__FILE__));

require_once __DIR__ . '/filemanager.php';

$hash = md5($studentName . "!-=" . $studentGroup . "!-=" . $teacherName . "!-=" . $teacherGroup . "!-=" . $discipline . "!-=" . $workNumber . "!-=" . $city . "!-=" . $year);

$cacheDir = $root . '/cache';
if (!is_dir($cacheDir) && !@mkdir($cacheDir, 0755) && !is_dir($cacheDir)) {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
    return;
}

$cRoot = $cacheDir . '/' . $hash;
$lock = @fopen($cRoot . '.lock', 'c');
if ($lock === false || !flock($lock, LOCK_EX)) {
    http_response_code(500);
    echo json_encode(["status" => "error"]);
    return;
}

if (!file_exists($cRoot . ".docx")) {

    if (is_dir($cRoot)) {
        rmdir_recursive($cRoot);
    }

    xcopy($root . '/template', $cRoot);

    $document = $cRoot . "/word/document.xml";

    $documentData = file_get_contents($document);

    $replaceData = [
        "%DISCIPLINE%" => $discipline,
        "%WNUM%" => $workNumber,
        "%STNAME%" => $studentName,
        "%STGROUP%" => $studentGroup,
        "%TEANAME%" => $teacherName,
        "%TEAGROUP%" => $teacherGroup,
        "%YEAR%" => $year,
        "%CITY%" => $city,
    ];

    $documentData = strtr($documentData, array_map(static function ($value) {
        return htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }, $replaceData));

    file_put_contents($document, $documentData);

    zip($cRoot, $cRoot . '.zip');

    rename($cRoot . '.zip', $cRoot . '.docx');

    chmod($cRoot . '.docx', 0644);

}

flock($lock, LOCK_UN);
fclose($lock);

$logDir = $root . "/logs/";

if (!is_dir($logDir)) {
    @mkdir($logDir);
}

$loadname = str_replace('-', '', $studentGroup) . "-" . $discipline . "#" . $workNumber . "-" . $studentName . ".docx";

file_put_contents($logDir . date('Y.m.d') . ".log", date("H:i:s") . ": " . $loadname . "\n", FILE_APPEND | LOCK_EX);

echo json_encode([
    "status" => "ok",
    "file" => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/cache/' . $hash . '.docx',
    "loadname" => $loadname,
]);