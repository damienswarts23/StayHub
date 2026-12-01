<?php
require_once __DIR__.'/bootstrap.php';
$config = is_file(__DIR__.'/config.local.php') ? require __DIR__.'/config.local.php' : [];
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$mysqli = new mysqli(getenv('STAYHUB_DB_HOST') ?: ($config['host']??'127.0.0.1'), getenv('STAYHUB_DB_USER') ?: ($config['user']??'root'), getenv('STAYHUB_DB_PASSWORD') !== false ? getenv('STAYHUB_DB_PASSWORD') : ($config['password']??''), getenv('STAYHUB_DB_NAME') ?: ($config['database']??'cput_stays'), (int)(getenv('STAYHUB_DB_PORT') ?: ($config['port']??3306)));
$mysqli->set_charset('utf8mb4');
return $mysqli;
