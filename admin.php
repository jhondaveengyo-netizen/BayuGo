<?php
require 'inc.php'; need('admin'); chk();
$feedback='';
$feedbackType='success';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=$_POST['act']??'';
    if($action==='verify'){
        $status=($_POST['s']??'')==='Verified'?'Verified':'Rejected';
        ex("UPDATE drivers SET status=? WHERE user_id=?",'si',$status,(int)($_POST['id']??0));
        $feedback=$status==='Verified'?'Driver verified.':'Driver rejected and removed from the review list.';
    }elseif($action==='fare'){
        $vehicle=trim($_POST['v']??'');
        $base=$_POST['base']??'';
        $perKm=$_POST['km']??'';
        if(!is_numeric($base)||!is_numeric($perKm)||(float)$base<0||(float)$perKm<0||(float)$base>99999.99||(float)$perKm>99999.99){
            $feedback='Enter valid non-negative fare amounts.';
            $feedbackType='danger';
        }elseif(!q("SELECT vehicle_type FROM fare_rates WHERE vehicle_type=?",'s',$vehicle)){
            $feedback='That vehicle fare rate was not found.';
            $feedbackType='danger';
        }else{
            ex("UPDATE fare_rates SET base_fare=?,per_km=?,note='Set by admin' WHERE vehicle_type=?",'dds',(float)$base,(float)$perKm,$vehicle);
            $feedback='Fare rate saved.';
        }
    }elseif($action==='brgy'){
        $name=trim($_POST['name']??'');
        if($name===''||strlen($name)>80){
            $feedback='Enter a barangay name up to 80 characters.';
            $feedbackType='danger';
        }elseif(q("SELECT id FROM barangays WHERE name=?",'s',$name)){
            $feedback='That barangay already exists.';
            $feedbackType='danger';
        }else{
            ex("INSERT INTO barangays(name) VALUES(?)",'s',$name);
            $feedback='Barangay added.';
        }
    }elseif($action==='lm'){
        $barangay=(int)($_POST['b']??0);
        $name=trim($_POST['name']??'');
        if($name===''||strlen($name)>120){
            $feedback='Enter a landmark name up to 120 characters.';
            $feedbackType='danger';
        }elseif(!q("SELECT id FROM barangays WHERE id=?",'i',$barangay)){
            $feedback='Choose a valid barangay for this landmark.';
            $feedbackType='danger';
        }elseif(q("SELECT id FROM pickup_locations WHERE barangay_id=? AND name=?",'is',$barangay,$name)){
            $feedback='That landmark already exists in this barangay.';
            $feedbackType='danger';
        }else{
            ex("INSERT INTO pickup_locations(barangay_id,name) VALUES(?,?)",'is',$barangay,$name);
            $feedback='Landmark added.';
        }
    }elseif($action==='route'){
        $from=(int)($_POST['f']??0);
        $to=(int)($_POST['to']??0);
        $distance=$_POST['km']??'';
        if($from<1||$to<1||$from===$to){
            $feedback='Choose two different barangays for the route.';
            $feedbackType='danger';
        }elseif(!is_numeric($distance)||(float)$distance<=0||(float)$distance>9999.9){
            $feedback='Enter a route distance greater than zero and up to 9999.9 km.';
            $feedbackType='danger';
        }elseif(count(q("SELECT id FROM barangays WHERE id IN (?,?)",'ii',$from,$to))!==2){
            $feedback='Choose two valid barangays for the route.';
            $feedbackType='danger';
        }else{
            $km=(float)$distance;
            foreach([[$from,$to],[$to,$from]] as $route){
                ex("INSERT INTO routes(from_b,to_b,distance_km) VALUES(?,?,?) ON DUPLICATE KEY UPDATE distance_km=VALUES(distance_km)",'iid',$route[0],$route[1],$km);
            }
            $feedback='Route distance saved for both directions.';
        }
    }else{
        $feedback='Unknown admin action.';
        $feedbackType='danger';
    }

    $_SESSION['admin_feedback']=['message'=>$feedback,'type'=>$feedbackType];
    header('Location: admin.php');
    exit;
}
$adminFeedback=$_SESSION['admin_feedback']??null;
unset($_SESSION['admin_feedback']);
$count=fn($table)=>q("SELECT COUNT(*) c FROM $table")[0]['c'];
$br=q("SELECT * FROM barangays ORDER BY name");
top('Admin');
?>
<style>
.admin-heading{align-items:center}
.admin-heading .admin-kicker{display:inline-block;margin-bottom:8px;color:#43845a;font-size:.76rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase}
.admin-stat{position:relative;overflow:hidden;padding:20px}
.admin-stat:after{position:absolute;right:-20px;bottom:-38px;width:110px;height:110px;border-radius:50%;background:#edf7f1;content:""}
.admin-stat-top{position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between}
.admin-stat-icon{display:grid;width:38px;height:38px;place-items:center;border-radius:12px;background:#edf7f1;color:#1b6b3a;font-size:.82rem;font-weight:800}
.admin-stat .stat-value{position:relative;z-index:1;font-size:1.6rem}
.admin-panel-title{display:flex;align-items:center;gap:10px}
.admin-panel-mark{width:9px;height:9px;border-radius:50%;background:#1b6b3a}
.admin-form-section+.admin-form-section{padding-top:18px;margin-top:18px;border-top:1px solid #e8efea}
.admin-form-label{display:block;margin-bottom:6px;color:#688071;font-size:.78rem;font-weight:700}
.admin-driver-table{min-width:720px}
.admin-booking-table{min-width:620px}
@media(max-width:575.98px){.admin-heading{align-items:start}.admin-stat{padding:15px}.admin-stat .stat-value{font-size:1.35rem}}
</style>
<div class="page-heading admin-heading">
    <div><span class="admin-kicker">Management console</span><h1>Admin dashboard</h1><p>Manage fares, locations, drivers, and ride activity.</p></div>
</div>
<?php if($adminFeedback): ?>
<div class="alert alert-<?= e($adminFeedback['type']) ?> alert-dismissible fade show" role="<?= $adminFeedback['type']==='danger'?'alert':'status' ?>">
    <?= e($adminFeedback['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>
<div class="row g-3 mb-4">
<?php $stats=[
['Passengers',$count('passengers')],['Drivers',$count('drivers')],['Barangays',$count('barangays')],['Bookings',$count('bookings')],
['Completed',q("SELECT COUNT(*) c FROM bookings WHERE status='Completed'")[0]['c']],['Revenue','₱'.number_format(q("SELECT COALESCE(SUM(amount),0) s FROM payments")[0]['s'],2)]
]; $statMarks=['P','D','B','R','✓','₱']; foreach($stats as $i=>$s): ?>
<div class="col-6 col-md-4 col-xl-2"><div class="stat-card admin-stat"><div class="admin-stat-top"><span class="stat-label"><?= e($s[0]) ?></span><span class="admin-stat-icon"><?= $statMarks[$i] ?></span></div><strong class="stat-value"><?= $s[1] ?></strong></div></div>
<?php endforeach; ?>
</div>
<?php $drivers=q("SELECT u.id,u.name,d.license_no,d.status,v.type,v.plate_no FROM drivers d JOIN users u ON u.id=d.user_id JOIN vehicles v ON v.driver_id=u.id WHERE d.status<>'Rejected'"); ?>
<div class="card mb-3"><div class="card-header-clean d-flex justify-content-between align-items-center gap-2"><div><div class="admin-panel-title"><span class="admin-panel-mark"></span><h5 class="mb-0 fw-bold">Driver verification</h5></div><small class="text-secondary">Rejected applications are removed from this list.</small></div><span class="status-badge"><?= count($drivers) ?> driver<?= count($drivers)===1?'':'s' ?></span></div><div class="table-responsive p-2">
<table class="table modern-table admin-driver-table mb-0"><thead><tr><th>Name</th><th>License</th><th>Vehicle</th><th>Status</th><th class="text-end">Action</th></tr></thead><tbody>
<?php if(!$drivers): ?><tr><td colspan="5"><div class="empty-state my-2">No driver accounts to review yet.</div></td></tr><?php endif; ?>
<?php foreach($drivers as $d): ?>
<tr><td class="fw-semibold"><?= e($d['name']) ?></td><td><?= e($d['license_no']) ?></td><td><?= e($d['type'].' '.$d['plate_no']) ?></td><td><span class="status-badge <?= $d['status']==='Rejected'?'danger':($d['status']==='Pending'?'warning':'') ?>"><?= e($d['status']) ?></span></td><td><form method="post" class="d-flex justify-content-end gap-2"><?= tok() ?><input type="hidden" name="act" value="verify"><input type="hidden" name="id" value="<?= $d['id'] ?>"><button name="s" value="Verified" class="btn btn-sm btn-g">Verify</button><button name="s" value="Rejected" class="btn btn-sm btn-outline-danger">Reject</button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div></div>
<div class="row g-3">
<div class="col-12 col-lg-6"><div class="card"><div class="card-header-clean"><div class="admin-panel-title"><span class="admin-panel-mark"></span><h5 class="mb-0 fw-bold">Fare rates</h5></div></div><div class="card-body-clean">
<?php foreach(q("SELECT * FROM fare_rates") as $f): ?><form method="post" class="row g-2 admin-form-section"><?= tok() ?><input type="hidden" name="act" value="fare"><input type="hidden" name="v" value="<?= e($f['vehicle_type']) ?>"><div class="col-12 d-flex justify-content-between align-items-center"><strong><?= e($f['vehicle_type']) ?></strong><span class="text-secondary small"><?= e($f['note']) ?></span></div><div class="col-5"><label class="admin-form-label" for="base-<?= e($f['vehicle_type']) ?>">Base fare (₱)</label><input id="base-<?= e($f['vehicle_type']) ?>" class="form-control" name="base" type="number" min="0" step="0.01" value="<?= e($f['base_fare']) ?>" required></div><div class="col-5"><label class="admin-form-label" for="km-<?= e($f['vehicle_type']) ?>">Per kilometer (₱)</label><input id="km-<?= e($f['vehicle_type']) ?>" class="form-control" name="km" type="number" min="0" step="0.01" value="<?= e($f['per_km']) ?>" required></div><div class="col-2 d-flex align-items-end"><button class="btn btn-g w-100">Save</button></div></form><?php endforeach; ?><p class="small text-secondary mb-0 mt-3">Fares are calculated from the base rate plus the per-kilometer rate.</p></div></div></div>
<div class="col-12 col-lg-6"><div class="card"><div class="card-header-clean"><div class="admin-panel-title"><span class="admin-panel-mark"></span><h5 class="mb-0 fw-bold">Locations & routes</h5></div></div><div class="card-body-clean">
<form method="post" class="admin-form-section"><?= tok() ?><input type="hidden" name="act" value="brgy"><label class="admin-form-label" for="new-barangay">Add barangay</label><div class="d-flex gap-2"><input id="new-barangay" class="form-control" name="name" placeholder="Barangay name" required><button class="btn btn-g px-4">Add</button></div></form>
<form method="post" class="row g-2 admin-form-section"><?= tok() ?><input type="hidden" name="act" value="lm"><div class="col-12"><label class="admin-form-label" for="landmark-barangay">Add landmark</label></div><div class="col-5"><select id="landmark-barangay" class="form-select" name="b"><?php foreach($br as $b) echo '<option value="'.$b['id'].'">'.e($b['name']).'</option>'; ?></select></div><div class="col-7 d-flex gap-2"><input class="form-control" name="name" placeholder="Landmark name" required><button class="btn btn-g">Add</button></div></form>
<form method="post" class="row g-2 admin-form-section"><?= tok() ?><input type="hidden" name="act" value="route"><div class="col-12"><label class="admin-form-label">Set route distance</label></div><div class="col-6"><label class="admin-form-label" for="route-from">From barangay</label><select class="form-select" id="route-from" name="f" required><?php foreach($br as $b) echo '<option value="'.$b['id'].'">'.e($b['name']).'</option>'; ?></select></div><div class="col-6"><label class="admin-form-label" for="route-to">To barangay</label><select class="form-select" id="route-to" name="to" required><?php foreach($br as $index=>$b) echo '<option value="'.$b['id'].'"'.($index===1?' selected':'').'>'.e($b['name']).'</option>'; ?></select></div><div class="col-8"><label class="admin-form-label" for="route-km">Distance (km)</label><input id="route-km" class="form-control" name="km" type="number" min="0.1" max="9999.9" step="0.1" placeholder="e.g. 3.5" required></div><div class="col-4 d-flex align-items-end"><button class="btn btn-g w-100">Save route</button></div></form></div></div></div>
</div>
<?php $recentBookings=q("SELECT * FROM bookings ORDER BY id DESC LIMIT 20"); ?>
<div class="card mt-3"><div class="card-header-clean d-flex justify-content-between align-items-center"><div class="admin-panel-title"><span class="admin-panel-mark"></span><h5 class="mb-0 fw-bold">Recent bookings</h5></div><span class="text-secondary small">Latest <?= count($recentBookings) ?></span></div><div class="table-responsive p-2"><table class="table modern-table admin-booking-table mb-0"><thead><tr><th>#</th><th>Type</th><th>Fare</th><th>Status</th><th>Created</th></tr></thead><tbody><?php if(!$recentBookings): ?><tr><td colspan="5"><div class="empty-state my-2">No bookings to display yet.</div></td></tr><?php endif; foreach($recentBookings as $b): ?><tr><td class="fw-semibold">#<?= $b['id'] ?></td><td><?= e($b['vehicle_type']) ?></td><td>₱<?= number_format($b['fare'],2) ?></td><td><span class="status-badge <?= $b['status']==='Cancelled'?'danger':($b['status']==='Pending'?'warning':'') ?>"><?= e($b['status']) ?></span></td><td><?= e($b['created_at']) ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<?php bottom(); ?>
