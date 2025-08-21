<?php
// db.php
$DB_HOST = getenv('DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('DB_NAME') ?: 'ujian_app';
$DB_USER = getenv('DB_USER') ?: 'root';
$DB_PASS = getenv('DB_PASS') ?: '';


$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) { http_response_code(500); die('DB connect error: '.$mysqli->connect_error); }
$mysqli->set_charset('utf8mb4');


function json_response($data, int $code=200){ http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function get_client_ip(){ foreach(['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','HTTP_CLIENT_IP','REMOTE_ADDR'] as $k){ if(!empty($_SERVER[$k])){ $v=$_SERVER[$k]; if(strpos($v,',')!==false){ $v=trim(explode(',',$v)[0]); } return substr($v,0,45);} } return ''; }
?>