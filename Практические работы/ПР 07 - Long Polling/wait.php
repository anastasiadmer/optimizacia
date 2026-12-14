<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$known = (int)($_GET['version'] ?? 0);
$deadline = microtime(true) + 20;
do {
    $state = json_decode(file_get_contents(__DIR__.'/state.json'), true);
    if (!is_array($state)) { http_response_code(500); echo '{"error":"Invalid data"}'; exit; }
    if (($state['version'] ?? 0) > $known) break;
    usleep(500000);
} while (microtime(true) < $deadline);
echo json_encode($state, JSON_UNESCAPED_UNICODE);
