<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

$input = file_get_contents('php://input');
$data  = json_decode($input, true);

$query = trim($data['query'] ?? '');
if ($query === '') {
    echo json_encode(['ok' => false, 'error' => 'Empty query']);
    exit;
}

$user_id = $_SESSION['user_id'] ?? null;
$ip      = $_SERVER['REMOTE_ADDR'] ?? null;
$ua      = $_SERVER['HTTP_USER_AGENT'] ?? null;

$stmt = $pdo->prepare("
    INSERT INTO search_queries (user_id, query_text, source_page, user_ip, user_agent)
    VALUES (?, ?, 'main', ?, ?)
");
$stmt->execute([$user_id, $query, $ip, $ua]);

echo json_encode(['ok' => true]);
