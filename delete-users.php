<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? '';
$file = __DIR__ . '/data/users.json';

$users = json_decode(file_get_contents($file), true) ?: [];
$users = array_filter($users, fn($u) => $u['id'] !== $id);
file_put_contents($file, json_encode(array_values($users), JSON_PRETTY_PRINT), LOCK_EX);

echo json_encode(['success' => true]);
?>