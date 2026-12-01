<?php
require __DIR__.'/bootstrap.php'; require_role('admin');
if ($_SERVER['REQUEST_METHOD']!=='POST') { include __DIR__.'/add_accommodation.html'; exit; }
check_post();
foreach (['name'=>150,'address'=>255,'contact_num'=>20,'amenities'=>65535] as $field=>$max) if (!is_string($_POST[$field]??null) || trim($_POST[$field])==='' || strlen($_POST[$field])>$max) fail('Complete all accommodation details within their length limits.');
$types=$_POST['rm_type']??[]; $totals=$_POST['tot_rms']??[]; $prices=$_POST['price']??[];
if (!is_array($types) || !is_array($totals) || !is_array($prices) || !count($types) || count($types)>100 || count($types)!==count($totals) || count($types)!==count($prices)) fail('Add at least one valid room type.');
$rows=[];
foreach ($types as $i=>$type) {
 $total=filter_var($totals[$i]??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>100000]]); $price=filter_var($prices[$i]??null,FILTER_VALIDATE_FLOAT);
 if (!is_string($type) || trim($type)==='' || strlen($type)>100 || !$total || $price===false || $price<=0 || $price>99999999.99) fail('Every room needs a type, positive room count and price.');
 $rows[]=[trim($type),$total,$price];
}
$mysqli=require __DIR__.'/database.php'; $mysqli->begin_transaction();
try {
 $name=trim($_POST['name']); $address=trim($_POST['address']); $contact=trim($_POST['contact_num']); $amenities=trim($_POST['amenities']); $admin=$_SESSION['user_id'];
 $stmt=$mysqli->prepare('INSERT INTO accommodation (AdminID,Name,Address,ContactNum,Amenities) VALUES (?,?,?,?,?)'); $stmt->bind_param('issss',$admin,$name,$address,$contact,$amenities); $stmt->execute(); $id=$mysqli->insert_id;
 $stmt=$mysqli->prepare('INSERT INTO rooms (AccommodationID,RmType,TotRms,AvailableRms,PricePerRmType) VALUES (?,?,?,?,?)');
 foreach ($rows as [$type,$total,$price]) { $stmt->bind_param('isiid',$id,$type,$total,$total,$price); $stmt->execute(); } $mysqli->commit();
} catch(Throwable $e) { $mysqli->rollback(); throw $e; }
header('Location: admins-profile.php'); exit;
