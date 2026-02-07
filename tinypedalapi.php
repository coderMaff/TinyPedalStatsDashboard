<?php
header("Content-Type: application/json");
$config = require 'config.php';

// --- DEBUGGING LOGIC ---
$logFile = 'debug.txt';
$debugData = [
    'time' => date('Y-m-d H:i:s'),
    'method' => $_SERVER['REQUEST_METHOD'],
    'received_user' => $_GET['username'] ?? 'MISSING',
    'received_pass' => $_GET['password'] ?? 'MISSING',
    'expected_user' => $config['api_user']
];

// Check if password matches
$passMatch = password_verify($debugData['received_pass'], $config['api_pass_hash']) ? 'YES' : 'NO';
$debugData['password_match'] = $passMatch;

// Write to file
// file_put_contents($logFile, print_r($debugData, true), FILE_APPEND);
// --- END DEBUGGING ---

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Use POST"]);
    exit;
}

if ($debugData['received_user'] !== $config['api_user'] || $passMatch === 'NO') {
    http_response_code(401);
    echo json_encode(["error" => "Unauthorized", "debug_hint" => "Check debug.txt"]);
    exit;
}

$jsonInput = file_get_contents('php://input');

if (empty($jsonInput)) {
    http_response_code(400);
    echo json_encode(["error" => "No JSON received"]);
    exit;
}

if (file_put_contents('data.json', $jsonInput)) {
    echo json_encode(["status" => "success"]);
} else {
    http_response_code(500);
    echo json_encode(["error" => "Write failed"]);
}