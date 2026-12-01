<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
date_default_timezone_set('Africa/Johannesburg');
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fail(string $m, int $s=422): never { http_response_code($s); echo '<meta charset="utf-8"><h1>StayHub</h1><p>'.h($m).'</p><a href="homepage.php">Browse stays</a>'; exit; }
function require_role(string $r): void { if (empty($_SESSION['user_id'])) { header('Location: login.php'); exit; } if (($_SESSION['role']??'')!==$r) fail('Access denied.',403); }
function csrf_field(): string { $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function check_post(): void { if ($_SERVER['REQUEST_METHOD']!=='POST') fail('Submit the form.',405); if (!is_string($_POST['csrf']??null) || !hash_equals($_SESSION['csrf']??'',$_POST['csrf'])) fail('Reload the form and try again.',403); }
set_exception_handler(function(Throwable $e) { error_log((string)$e); if (basename($_SERVER['SCRIPT_NAME']??'')==='search-api.php') { http_response_code(503); header('Content-Type: application/json'); echo '{"error":"Search is temporarily unavailable."}'; exit; } fail('Service unavailable. Check database configuration and server logs.',503); });
