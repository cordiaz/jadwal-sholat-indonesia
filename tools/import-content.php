<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require dirname(__DIR__) . '/config.php';
if ($argc < 5 || !in_array($argv[1], ['indonesian_affairs', 'indonesian_sabiq', 'hadith'], true)) {
    fwrite(STDERR, "Usage: php tools/import-content.php KEY VERSION FILE.csv text=HEADER ...\n");
    exit(1);
}
[, $key, $version, $file] = $argv;
$quran = $key !== 'hadith';
$input = fopen($file, 'rb');
if (!$input || !trim($version)) {
    throw new RuntimeException('Berkas atau versi tidak valid');
}
if (fread($input, 3) !== "\xef\xbb\xbf") rewind($input);
$delimiter = getenv('CSV_DELIMITER') ?: ',';
$header = fgetcsv($input, 0, $delimiter, '"', '');
$columns = [];
foreach (array_slice($argv, 4) as $arg) {
    [$field, $name] = array_pad(explode('=', $arg, 2), 2, '');
    $matches = array_keys($header, $name, true);
    if (!in_array($field, ['text', 'arabic', 'explanation', 'reference', 'surah', 'ayah', 'narrator'], true)
        || count($matches) !== 1) {
        throw new RuntimeException("Kolom tidak dikenal atau ambigu: $arg");
    }
    $columns[$field] = $matches[0];
}
$lengths = require __DIR__ . '/surah-lengths.php';
$rows = [];
$seen = [];
while (($record = fgetcsv($input, 0, $delimiter, '"', '')) !== false) {
    if ($record === [null]) continue;
    if (count($record) !== count($header)) throw new RuntimeException('Jumlah kolom berbeda');
    $item = [];
    foreach ($columns as $field => $index) $item[$field] = $record[$index];
    if (trim($item['text'] ?? '') === '') throw new RuntimeException('Teks kosong');
    if ($quran) {
        $surah = filter_var($item['surah'] ?? '', FILTER_VALIDATE_INT);
        $ayah = filter_var($item['ayah'] ?? '', FILTER_VALIDATE_INT);
        if ($surah < 1 || $surah > 114 || $ayah < 1 || $ayah > $lengths[$surah - 1] || isset($seen[$surah][$ayah])) {
            throw new RuntimeException('Nomor ayat tidak valid atau berulang');
        }
        $seen[$surah][$ayah] = true;
        $item['reference'] = "QS. $surah:$ayah";
    } elseif (!empty($item['narrator'])) {
        $item['reference'] = ($item['reference'] ?? '') . (empty($item['reference']) ? '' : ' · ') . $item['narrator'];
    }
    $rows[] = $item;
}
fclose($input);
if (!$rows || ($quran && (count($rows) !== 6236 || count($seen) !== 114))) {
    throw new RuntimeException('Jumlah data tidak sesuai');
}
$json = json_encode(compact('version', 'rows'), JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
$dir = ($config['daily_data_dir'] ?? dirname(__DIR__) . '/data') . ($quran ? '/quran' : '/hadith');
if (!is_dir($dir) && !mkdir($dir, 0755, true)) exit(1);
$target = $dir . '/' . ($quran ? $key : 'indonesian') . '.json';
$tmp = tempnam($dir, 'import');
if (file_put_contents($tmp, $json) !== strlen($json) || !rename($tmp, $target)) {
    if (is_file($tmp)) unlink($tmp);
    exit(1);
}
echo count($rows) . " baris ($version) -> $target\n";
