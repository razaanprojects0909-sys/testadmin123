<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$filePath = __DIR__ . '/data/users.json';
if (!is_dir(__DIR__ . '/data')) mkdir(__DIR__ . '/data', 0755, true);
if (!file_exists($filePath)) file_put_contents($filePath, '[]', LOCK_EX);

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) { echo json_encode(['success' => false, 'msg' => 'Invalid data']); exit; }

$data = [
    'id' => uniqid('txn_'),
    'type' => $input['type'] ?? '',
    'email' => trim($input['email'] ?? ''),
    'mobile' => trim($input['mobile'] ?? ''),
    'password' => trim($input['password'] ?? ''),
    'amount' => trim($input['amount'] ?? ''),
    'utr' => trim($input['utr'] ?? ''),
    'timestamp' => time(),
    'date' => date('Y-m-d')
];

$users = json_decode(file_get_contents($filePath), true) ?: [];
$users[] = $data;
file_put_contents($filePath, json_encode($users, JSON_PRETTY_PRINT), LOCK_EX);

echo json_encode(['success' => true, 'msg' => 'Saved Successfully']);
?>