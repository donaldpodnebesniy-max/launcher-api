<?php
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');
echo json_encode([[
  'name' => SERVER_NAME, 'color' => SERVER_COLOR, 'status' => 0,
  'recommend' => true, 'newstatus' => false,
  'edgar_host' => SERVER_HOST, 'edgar_port' => SERVER_PORT, 'id' => 0
]], JSON_UNESCAPED_UNICODE);
