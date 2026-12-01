<?php
require __DIR__.'/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: register.html'); exit; }
$role=$_POST['role']??'';
if (!in_array($role,['student','admin'],true)) fail('Choose a student or host account.');
foreach (['id_num'=>20,'first_name'=>100,'last_name'=>100,'email'=>150,'cell_number'=>20] as $field=>$max) {
 if (!is_string($_POST[$field]??null) || trim($_POST[$field])==='' || strlen($_POST[$field])>$max) fail('Complete all required fields within their length limits.');
}
$id=trim($_POST['id_num']); $first=trim($_POST['first_name']); $last=trim($_POST['last_name']); $email=strtolower(trim($_POST['email'])); $cell=trim($_POST['cell_number']);
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) fail('Enter a valid email.');
$password=$_POST['password']??'';
if (!is_string($password) || strlen($password)<8 || strlen($password)>72) fail('Use a password between 8 and 72 bytes.');
$hash=password_hash($password,PASSWORD_DEFAULT);
$mysqli=require __DIR__.'/database.php';
foreach (['admin','student'] as $table) { $stmt=$mysqli->prepare("SELECT Email FROM $table WHERE Email=?"); $stmt->bind_param('s',$email); $stmt->execute(); if ($stmt->get_result()->num_rows) fail('Email already registered.',409); }
try {
 if ($role==='admin') {
  $stmt=$mysqli->prepare('INSERT INTO admin (IDNum,FirstName,LastName,Email,CellNumber,Password) VALUES (?,?,?,?,?,?)'); $stmt->bind_param('ssssss',$id,$first,$last,$email,$cell,$hash);
 } else {
  $number=filter_var($_POST['stud_number']??'',FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>2147483647]]);
  $year=filter_var($_POST['enrollment_year']??'',FILTER_VALIDATE_INT,['options'=>['min_range'=>1900,'max_range'=>(int)date('Y')+1]]); $funding=$_POST['funding']??'';
  if (!$number || !$year || !in_array($funding,['Bursary','Self-Funded','Other'],true)) fail('Enter valid student details.');
  $stmt=$mysqli->prepare('INSERT INTO student (StudNum,IDNum,FirstName,LastName,Email,CellNumr,EnrollYr,Password,Funding) VALUES (?,?,?,?,?,?,?,?,?)'); $stmt->bind_param('isssssiss',$number,$id,$first,$last,$email,$cell,$year,$hash,$funding);
 }
 $stmt->execute();
} catch (mysqli_sql_exception $e) { if ($e->getCode()===1062) fail('ID or student number already registered.',409); throw $e; }
session_regenerate_id(true); $_SESSION['user_id']=$role==='admin' ? $mysqli->insert_id : $number; $_SESSION['role']=$role;
header('Location: '.($role==='admin'?'admin-panel.php':'homepage.php')); exit;
