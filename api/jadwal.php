<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/api.php';

$config = apico_config();

$regencyCode = trim($_GET['regency_code'] ?? $config['default_regency']);
$startDate   = trim($_GET['start_date'] ?? '');
$endDate     = trim($_GET['end_date'] ?? '');
$page        = (int) ($_GET['page'] ?? 1);

if ($regencyCode === '') {
    http_response_code(400);
    echo json_encode(['is_success' => false, 'message' => 'regency_code wajib diisi', 'data' => null]);
    exit;
}

$query = ['regency_code' => $regencyCode, 'page' => $page];
if ($startDate !== '') $query['start_date'] = $startDate;
if ($endDate !== '')   $query['end_date']   = $endDate;

$result = apico_get('', $query);

echo json_encode($result);
