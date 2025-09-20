<?php
$DB_HOST = getenv('UGM_DSH_DB_HOST') ?: 'localhost';
$DB_USER = getenv('UGM_DSH_DB_USER') ?: 'root';
$DB_PASS = getenv('UGM_DSH_DB_PASS') ?: '';
$DB_NAME = getenv('UGM_DSH_DB_NAME') ?: 'ugm_dsh';
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) { http_response_code(500); header('Content-Type: application/json'); echo json_encode(['ok'=>false, 'error'=>'DB connection failed: '.$mysqli->connect_error]); exit; }
$mysqli->set_charset('utf8mb4');
?>