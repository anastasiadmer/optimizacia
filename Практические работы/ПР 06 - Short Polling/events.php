<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$data = json_decode(file_get_contents(__DIR__ . '/events.json'), true);
if (!is_array($data)) { http_response_code(500); echo '{"error":"Invalid data"}'; exit; }
echo json_encode(['events'=>$data,'serverTime'=>date('c')], JSON_UNESCAPED_UNICODE);
