<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/api.php';

$q = trim($_GET['q'] ?? '');

$all = apico_get_all_regencies();

if ($q !== '') {
    $qUpper = mb_strtoupper($q);
    $all = array_values(array_filter($all, function ($item) use ($qUpper) {
        return mb_strpos(mb_strtoupper($item['name']), $qUpper) !== false;
    }));
    // Batasi hasil pencarian biar ringan di sisi client
    $all = array_slice($all, 0, 50);
}

echo json_encode([
    'is_success' => true,
    'data'       => $all,
]);
