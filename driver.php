<?php
require 'inc.php'; need('driver'); chk();
$uid=$_SESSION['uid'];
$d=q("SELECT d.*,v.type FROM drivers d JOIN vehicles v ON v.driver_id=d.user_id WHERE d.user_id=?",'i',$uid)[0]; $ok=$d['status']==='Verified';
$next=['Driver Accepted'=>'Driver Arriving','Driver Arriving'=>'On Trip','On Trip'=>'Completed'];
if($_SERVER['REQUEST_METHOD']==='POST'&&$ok){
$a=$_POST['act']??'';
if($a==='online')ex("UPDATE drivers SET online=1-online WHERE user_id=?",'i',$uid);
if($a==='accept'){ex("UPDATE bookings SET driver_id=?,status='Driver Accepted' WHERE id=? AND status='Pending' AND driver_id IS NULL AND vehicle_type=?",'iis',$uid,(int)$_POST['id'],$d['type']);$b=q("SELECT passenger_id FROM bookings WHERE id=? AND driver_id=?",'ii',(int)$_POST['id'],$uid)[0]??null;if($b)notify($b['passenger_id'],'A driver accepted booking #'.(int)$_POST['id'].'.');}
if($a==='next'){$b=q("SELECT * FROM bookings WHERE id=? AND driver_id=?",'ii',(int)$_POST['id'],$uid)[0]??null;if($b&&isset($next[$b['status']])){$s=$next[$b['status']];ex("UPDATE bookings SET status=? WHERE id=?",'si',$s,$b['id']);notify($b['passenger_id'],"Booking #{$b['id']}: $s.");if($s==='Completed'){ex("INSERT INTO payments(booking_id,amount) VALUES(?,?)",'id',$b['id'],$b['fare']);ex("INSERT INTO trip_history(booking_id,passenger_id,driver_id,fare) VALUES(?,?,?,?)",'iiid',$b['id'],$b['passenger_id'],$uid,$b['fare']);}}}
$d['online']=q("SELECT online FROM drivers WHERE user_id=?",'i',$uid)[0]['online'];
}
$sel="SELECT b.*,p.name pn,x.name dn,u.name pas,u.phone pph FROM bookings b JOIN barangays p ON p.id=pickup_b JOIN barangays x ON x.id=dest_b JOIN users u ON u.id=b.passenger_id";
$req=($ok&&$d['online'])?q("$sel WHERE b.status='Pending' AND b.vehicle_type=? ORDER BY b.id",'s',$d['type']):[];
$mine=q("$sel WHERE b.driver_id=? ORDER BY b.id DESC",'i',$uid);
$e=q("SELECT COUNT(*) c,COALESCE(SUM(fare),0) s FROM trip_history WHERE driver_id=?",'i',$uid)[0];$rt=q("SELECT ROUND(AVG(stars),1) a FROM ratings WHERE driver_id=?",'i',$uid)[0]['a'];
top('Driver');
?>
<div class="page-heading"><div><h1>Driver dashboard</h1><p>Manage availability and active rides.</p></div></div>
<?php if(!$ok): ?><div class="alert alert-warning">Your account is <?= e($d['status']) ?>. You can accept rides once an admin verifies your documents.</div><?php endif; ?>
<div class="row g-3 mb-4">
<div class="col-6 col-lg-3"><div class="stat-card"><span class="stat-label">Trips completed</span><strong class="stat-value"><?= $e['c'] ?></strong></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><span class="stat-label">Total earnings</span><strong class="stat-value">₱<?= number_format($e['s'],2) ?></strong></div></div>
<div class="col-6 col-lg-3"><div class="stat-card"><span class="stat-label">Average rating</span><strong class="stat-value"><?= $rt?:'–' ?></strong></div></div>
<div class="col-6 col-lg-3"><form method="post"><?= tok() ?><input type="hidden" name="act" value="online"><button class="btn w-100 h-100 <?= $d['online']?'btn-g':'btn-outline-g' ?>" <?= $ok?'':'disabled' ?>><?= $d['online']?'● Online':'○ Go online' ?></button></form></div>
</div>
<div class="row g-3">
<div class="col-12 col-xl-5">
<div class="card"><div class="card-header-clean d-flex justify-content-between"><h5 class="mb-0 fw-bold">Ride requests</h5><span class="status-badge"><?= e($d['type']) ?></span></div><div class="card-body-clean">
<?php if(!$req): ?><div class="empty-state">No requests right now.<?= $d['online']?'':' Go online to see requests.' ?></div><?php endif; foreach($req as $b): ?>
<div class="booking-item"><div class="booking-route"><?= e($b['pn']) ?> → <?= e($b['dn']) ?></div><div class="booking-meta mt-2"><?= e($b['pas']) ?> · <?= e($b['pph']) ?><br>₱<?= number_format($b['fare'],2) ?><?= $b['scheduled_at']?' · Scheduled '.e($b['scheduled_at']):'' ?></div><form method="post" class="mt-3"><?= tok() ?><input type="hidden" name="act" value="accept"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-g w-100">Accept ride</button></form></div>
<?php endforeach; ?></div></div></div>
<div class="col-12 col-xl-7">
<div class="card"><div class="card-header-clean"><h5 class="mb-0 fw-bold">My rides</h5></div><div class="card-body-clean">
<?php if(!$mine): ?><div class="empty-state">You have no assigned rides.</div><?php endif; foreach($mine as $b): ?>
<div class="booking-item"><div class="d-flex justify-content-between gap-2"><div class="booking-route">#<?= $b['id'] ?> <?= e($b['pn']) ?> → <?= e($b['dn']) ?></div><span class="status-badge"><?= e($b['status']) ?></span></div><div class="booking-meta mt-2"><?= e($b['pas']) ?> · ₱<?= number_format($b['fare'],2) ?></div><?php if(isset($next[$b['status']])): ?><form method="post" class="mt-3"><?= tok() ?><input type="hidden" name="act" value="next"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-g w-100">Mark: <?= e($next[$b['status']]) ?></button></form><?php endif; ?></div>
<?php endforeach; ?></div></div></div></div>
<?php bottom(); ?>
