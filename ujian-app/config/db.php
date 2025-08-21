<?php
require_once __DIR__ . '/config.php';
$mysqli = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_error) {
    http_response_code(500);
    die('<h1>DB connection error</h1><pre>' . $mysqli->connect_error . '</pre>');
}
$mysqli->set_charset('utf8mb4');
?>