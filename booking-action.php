<?php
require __DIR__.'/bootstrap.php';
$isHost=basename($_SERVER['SCRIPT_NAME'])==='update-booking-status.php';
require_role($isHost?'admin':'student'); check_post();
$id=filter_var($_POST['booking_id']??'',FILTER_VALIDATE_INT); if (!$id) fail('Invalid booking.');
$action=$isHost?($_POST['action']??''):'cancel';
if (!in_array($action,['approve','reject','cancel'],true)) fail('Invalid action.');
$mysqli=require __DIR__.'/database.php'; $mysqli->begin_transaction();
try {
 $stmt=$mysqli->prepare('SELECT b.*,a.AdminID FROM booking b JOIN accommodation a ON a.AccommodationID=b.AccommodationID WHERE b.BookingID=? FOR UPDATE'); $stmt->bind_param('i',$id); $stmt->execute(); $b=$stmt->get_result()->fetch_assoc();
 if (!$b || (string)$b[$isHost?'AdminID':'StudNum']!==(string)$_SESSION['user_id']) { $mysqli->rollback(); fail('Booking not found.',404); }
 if (($isHost && $b['BkStatus']!=='Pending') || (!$isHost && (!in_array($b['BkStatus'],['Pending','Confirmed'],true) || $b['PaymentStatus']==='Paid' || $b['StartDate']<=date('Y-m-d')))) { $mysqli->rollback(); fail('This booking can no longer be changed.',409); }
 $status=$action==='approve'?'Confirmed':($action==='reject'?'Rejected':'Cancelled');
 $stmt=$mysqli->prepare('UPDATE booking SET BkStatus=? WHERE BookingID=?'); $stmt->bind_param('si',$status,$id); $stmt->execute();
 if ($action!=='approve') { $stmt=$mysqli->prepare('UPDATE rooms SET AvailableRms=LEAST(TotRms,AvailableRms+1) WHERE RmNum=?'); $stmt->bind_param('i',$b['RmNum']); $stmt->execute(); }
 $mysqli->commit();
} catch(Throwable $e) { $mysqli->rollback(); throw $e; }
header('Location: '.($isHost?'admins-booking.php':'booking-summary.php')); exit;
