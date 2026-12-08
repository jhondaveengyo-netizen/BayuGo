<?php
require 'inc.php'; need('passenger'); chk();
$uid=$_SESSION['uid']; $msg=''; $msgType='success';
if($_SERVER['REQUEST_METHOD']==='POST'){
$a=$_POST['act']??'';
if($a==='book'){
$vt=$_POST['vtype']==='Habal-habal'?'Habal-habal':'Tricycle';$pb=(int)$_POST['pb'];$db_=(int)$_POST['db'];$pl=(int)$_POST['pl']?:null;$dl=(int)$_POST['dl']?:null;$sch=$_POST['sched']?date('Y-m-d H:i:s',strtotime($_POST['sched'])):null;
if(!q("SELECT id FROM barangays WHERE id=?",'i',$pb)||!q("SELECT id FROM barangays WHERE id=?",'i',$db_)){$msg='Choose valid barangays.';$msgType='danger';}
elseif($sch&&strtotime($sch)<time()){$msg='Scheduled time must be in the future.';$msgType='danger';}
else{$f=fare($vt,$pb,$db_);$id=ex("INSERT INTO bookings(passenger_id,vehicle_type,pickup_b,pickup_loc,dest_b,dest_loc,fare,scheduled_at) VALUES(?,?,?,?,?,?,?,?)",'isiiiids',$uid,$vt,$pb,$pl,$db_,$dl,$f,$sch);if($sch)ex("INSERT INTO reservations(booking_id,scheduled_at) VALUES(?,?)",'is',$id,$sch);notify($uid,"Booking #$id placed. Waiting for a driver.");$msg="Booking #$id placed.";}}
if($a==='cancel')ex("UPDATE bookings SET status='Cancelled' WHERE id=? AND passenger_id=? AND status IN('Pending','Driver Accepted')",'ii',(int)$_POST['id'],$uid);
if($a==='rate'){$b=q("SELECT * FROM bookings WHERE id=? AND passenger_id=? AND status='Completed'",'ii',(int)$_POST['id'],$uid)[0]??null;if($b&&!q("SELECT id FROM ratings WHERE booking_id=?",'i',$b['id']))ex("INSERT INTO ratings(booking_id,driver_id,stars,review) VALUES(?,?,?,?)",'iiis',$b['id'],$b['driver_id'],max(1,min(5,(int)$_POST['stars'])),substr($_POST['review']??'',0,250));}
if($a==='report')ex("INSERT INTO safety_reports(user_id,type,details) VALUES(?,?,?)",'iss',$uid,$_POST['type']==='Lost belongings'?'Lost belongings':'Safety concern',substr($_POST['details']??'',0,1000));}
$br=q("SELECT * FROM barangays ORDER BY name");$lm=q("SELECT * FROM pickup_locations ORDER BY name");$fr=q("SELECT * FROM fare_rates");$routes=q("SELECT from_b,to_b,distance_km FROM routes");
$bk=q("SELECT b.*,p.name pn,d.name dn,u.name driver,u.phone dphone FROM bookings b JOIN barangays p ON p.id=pickup_b JOIN barangays d ON d.id=dest_b LEFT JOIN users u ON u.id=b.driver_id WHERE passenger_id=? ORDER BY b.id DESC",'i',$uid);
top('Passenger');
?>
<div class="page-heading"><div><h1>Passenger dashboard</h1><p>Book a ride and track your trips.</p></div></div>
<?php if($msg): ?><div class="alert alert-<?= e($msgType) ?>" role="<?= $msgType==='danger'?'alert':'status' ?>"><?= e($msg) ?></div><?php endif; ?>
<div class="row g-3">
<div class="col-12 col-xl-5">
<div class="card"><div class="card-header-clean"><h5 class="mb-0 fw-bold">Book a ride</h5></div><div class="card-body-clean">
<form method="post" id="bf"><?= tok() ?><input type="hidden" name="act" value="book">
<div class="mb-3"><label class="form-label fw-semibold" for="vtype">Vehicle</label><select class="form-select" name="vtype" id="vtype"><?php foreach($fr as $f) echo '<option>'.e($f['vehicle_type']).'</option>'; ?></select></div>
<div class="mb-3"><label class="form-label fw-semibold">Pickup barangay</label><select class="form-select" name="pb" id="pb" required><?php foreach($br as $b) echo '<option value="'.$b['id'].'">'.e($b['name']).'</option>'; ?></select></div>
<div class="mb-3"><label class="form-label fw-semibold">Pickup landmark <span class="text-muted fw-normal">(optional)</span></label><select class="form-select" name="pl" id="pl"></select></div>
<div class="mb-3"><label class="form-label fw-semibold">Destination barangay</label><select class="form-select" name="db" id="db" required><?php foreach($br as $b) echo '<option value="'.$b['id'].'">'.e($b['name']).'</option>'; ?></select></div>
<div class="mb-3"><label class="form-label fw-semibold">Destination landmark <span class="text-muted fw-normal">(optional)</span></label><select class="form-select" name="dl" id="dl"></select></div>
<div class="mb-3"><label class="form-label fw-semibold">Schedule <span class="text-muted fw-normal">(optional)</span></label><input type="datetime-local" class="form-control" name="sched"></div>
<p class="small text-secondary mb-3">Estimated fare: <strong id="fe" class="text-dark" aria-live="polite">–</strong><br><span class="small">Final fare is based on the configured route distance and fare rate.</span></p>
<button class="btn btn-g w-100">Confirm booking</button></form></div></div>
<div class="card mt-3"><div class="card-header-clean"><h5 class="mb-0 fw-bold">Safety center</h5></div><div class="card-body-clean">
<form method="post"><?= tok() ?><input type="hidden" name="act" value="report"><select class="form-select mb-3" name="type"><option>Safety concern</option><option>Lost belongings</option></select><textarea class="form-control mb-3" name="details" rows="3" placeholder="Describe what happened..." required></textarea><button class="btn btn-outline-g w-100">Send report</button></form></div></div>
</div>
<div class="col-12 col-xl-7">
<div class="card"><div class="card-header-clean d-flex justify-content-between"><h5 class="mb-0 fw-bold">My bookings</h5><span class="status-badge"><?= count($bk) ?> trip<?= count($bk)==1?'':'s' ?></span></div><div class="card-body-clean">
<?php if(!$bk): ?><div class="empty-state">No bookings yet. Start with your first ride.</div><?php endif; ?>
<?php foreach($bk as $b): ?>
<div class="booking-item">
<div class="d-flex justify-content-between gap-2"><div class="booking-route">#<?= $b['id'] ?> <?= e($b['pn']) ?> → <?= e($b['dn']) ?></div><span class="status-badge <?= $b['status']==='Cancelled'?'danger':($b['status']==='Pending'?'warning':'') ?>"><?= e($b['status']) ?></span></div>
<div class="booking-meta mt-2"><?= e($b['vehicle_type']) ?> · ₱<?= number_format($b['fare'],2) ?><?= $b['scheduled_at']?' · Scheduled '.e($b['scheduled_at']):'' ?><?= $b['driver']?' · '.e($b['driver']):'' ?></div>
<?php if(in_array($b['status'],['Pending','Driver Accepted'])): ?><form method="post" class="mt-3"><?= tok() ?><input type="hidden" name="act" value="cancel"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-sm btn-outline-danger">Cancel ride</button></form><?php endif; ?>
<?php if($b['status']==='Completed'&&!q("SELECT id FROM ratings WHERE booking_id=?",'i',$b['id'])): ?><form method="post" class="mt-3 row g-2"><?= tok() ?><input type="hidden" name="act" value="rate"><input type="hidden" name="id" value="<?= $b['id'] ?>"><div class="col-3"><select class="form-select" name="stars"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select></div><div class="col-6"><input class="form-control" name="review" placeholder="Write a review"></div><div class="col-3"><button class="btn btn-g w-100">Rate</button></div></form><?php endif; ?>
</div><?php endforeach; ?></div></div>
<div class="card mt-3"><div class="card-header-clean"><h5 class="mb-0 fw-bold">Notifications</h5></div><div class="card-body-clean">
<?php $notifications=q("SELECT * FROM notifications WHERE user_id=? ORDER BY id DESC LIMIT 5",'i',$uid); if(!$notifications) echo '<p class="text-secondary mb-0">No notifications yet.</p>'; foreach($notifications as $n) echo '<div class="border-bottom py-2 small">'.e($n['message']).'</div>'; ?>
</div></div></div></div>
<script>
const L=<?= json_encode($lm, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
const R=<?= json_encode($routes, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
const F=<?= json_encode($fr, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
function fill(b,l){
    const target=document.getElementById(l), selected=document.getElementById(b).value;
    target.innerHTML='<option value="0">None</option>'+L
        .filter(item=>Number(item.barangay_id)===Number(selected))
        .map(item=>`<option value="${item.id}">${String(item.name).replace(/[&<>"]/g,char=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[char]))}</option>`)
        .join('');
}
function updateFare(){
    const vehicle=document.getElementById('vtype').value;
    const pickup=Number(document.getElementById('pb').value);
    const destination=Number(document.getElementById('db').value);
    const rate=F.find(item=>item.vehicle_type===vehicle);
    const route=R.find(item=>Number(item.from_b)===pickup&&Number(item.to_b)===destination);
    const output=document.getElementById('fe');
    if(!rate){output.textContent='Unavailable';return;}
    const total=Number(rate.base_fare)+(route?Number(rate.per_km)*Number(route.distance_km):0);
    output.textContent='₱'+total.toFixed(2);
}
['pb','db'].forEach((field,index)=>{
    const landmark=index?'dl':'pl';
    fill(field,landmark);
    document.getElementById(field).addEventListener('change',()=>{fill(field,landmark);updateFare();});
});
document.getElementById('vtype').addEventListener('change',updateFare);
updateFare();
</script>
<?php bottom(); ?>
