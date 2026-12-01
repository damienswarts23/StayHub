<?php
require __DIR__.'/bootstrap.php'; require_role('student');
$mysqli=require __DIR__.'/database.php'; $id=(int)($_GET['booking_id']??0); $student=$_SESSION['user_id'];
$stmt=$mysqli->prepare("SELECT b.*,a.Name FROM booking b JOIN accommodation a ON a.AccommodationID=b.AccommodationID WHERE BookingID=? AND StudNum=? AND BkStatus='Confirmed' AND PaymentStatus='Pending Payment'"); $stmt->bind_param('ii',$id,$student); $stmt->execute(); $b=$stmt->get_result()->fetch_assoc(); if (!$b) fail('No confirmed unpaid booking found. Host approval is required before payment.',404);
?>
<!doctype html><meta charset="utf-8"><title>Payment information</title><h1>Payment information</h1><p><?=h($b['Name'])?>: R<?=number_format($b['TotCost'],2)?></p><p>Online payment processing is not configured. Contact your host to arrange payment. This page does not charge your account or mark the booking paid.</p><a href="booking-summary.php">Back to bookings</a>
