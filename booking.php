<?php
require __DIR__.'/bootstrap.php';
require_role('student');
$mysqli=require __DIR__.'/database.php';
$id=filter_var($_GET['accommodation_id']??$_POST['accommodation_id']??'',FILTER_VALIDATE_INT);
if (!$id) fail('Choose an accommodation.');
if ($_SERVER['REQUEST_METHOD']==='POST') {
 check_post();
 $start=DateTimeImmutable::createFromFormat('!Y-m-d',$_POST['start_date']??''); $end=DateTimeImmutable::createFromFormat('!Y-m-d',$_POST['end_date']??'');
 if (!$start || !$end || $start->format('Y-m-d')!==($_POST['start_date']??'') || $end->format('Y-m-d')!==($_POST['end_date']??'') || $start<new DateTimeImmutable('today') || $end<=$start) fail('Choose valid future dates with checkout after check-in.');
 $room=filter_var($_POST['room_id']??'',FILTER_VALIDATE_INT);
 $mysqli->begin_transaction();
 try {
  $stmt=$mysqli->prepare('SELECT * FROM rooms WHERE RmNum=? AND AccommodationID=? FOR UPDATE'); $stmt->bind_param('ii',$room,$id); $stmt->execute(); $r=$stmt->get_result()->fetch_assoc();
  if (!$r || $r['AvailableRms']<1) { $mysqli->rollback(); fail('This room is no longer available.',409); }
  $cost=round((float)$r['PricePerRmType']*$start->diff($end)->days,2); $s=$start->format('Y-m-d'); $e=$end->format('Y-m-d'); $student=$_SESSION['user_id'];
  $stmt=$mysqli->prepare("INSERT INTO booking (AccommodationID,StudNum,RmNum,BookingDate,StartDate,EndDate,PaymentStatus,TotCost,BkStatus) VALUES (?,?,?,CURDATE(),?,?,'Pending Payment',?,'Pending')"); $stmt->bind_param('iiissd',$id,$student,$room,$s,$e,$cost); $stmt->execute();
  $stmt=$mysqli->prepare('UPDATE rooms SET AvailableRms=AvailableRms-1 WHERE RmNum=?'); $stmt->bind_param('i',$room); $stmt->execute(); $mysqli->commit();
 } catch(Throwable $e) { $mysqli->rollback(); throw $e; }
 header('Location: booking-summary.php'); exit;
}
$stmt=$mysqli->prepare('SELECT a.Name,r.* FROM accommodation a JOIN rooms r ON a.AccommodationID=r.AccommodationID WHERE a.AccommodationID=? AND r.AvailableRms>0'); $stmt->bind_param('i',$id); $stmt->execute(); $rooms=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
if (!$rooms) fail('No rooms available.',404);
?>
<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Book a stay</title>
<style>body{font:18px system-ui;background:#071827;color:white;max-width:650px;margin:60px auto;padding:24px}form{display:grid;gap:18px}input,select,button{padding:14px;font:inherit}a{color:#f2b06f}</style>
<h1><?=h($rooms[0]['Name'])?></h1><p>Prices are per room per night. Your request reserves one room until the host approves or rejects it.</p>
<form method="post"><?=csrf_field()?><input type="hidden" name="accommodation_id" value="<?=h($id)?>"><label>Room <select name="room_id" required><?php foreach($rooms as $r): ?><option value="<?=h($r['RmNum'])?>"><?=h($r['RmType'])?> — R<?=number_format($r['PricePerRmType'],2)?> / night</option><?php endforeach; ?></select></label><label>Check-in <input type="date" name="start_date" min="<?=date('Y-m-d')?>" required></label><label>Checkout <input type="date" name="end_date" min="<?=date('Y-m-d')?>" required></label><button>Request booking</button></form><p><a href="homepage.php">Back to stays</a></p></html>
