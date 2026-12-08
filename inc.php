<?php
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
if(empty($_SESSION['t']))$_SESSION['t']=bin2hex(random_bytes(16));
mysqli_report(MYSQLI_REPORT_OFF);
$db=new mysqli('localhost','root','','bayugo');if($db->connect_error)die('Database error. Import database.sql first.');$db->set_charset('utf8mb4');
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function q($sql,$t='',...$p){global $db;$s=$db->prepare($sql);if($t)$s->bind_param($t,...$p);$s->execute();$r=$s->get_result();return $r?$r->fetch_all(MYSQLI_ASSOC):[];}
function ex($sql,$t='',...$p){global $db;$s=$db->prepare($sql);if($t)$s->bind_param($t,...$p);$s->execute();return $db->insert_id;}
function tok(){return '<input type="hidden" name="t" value="'.$_SESSION['t'].'">';}
function chk(){if($_SERVER['REQUEST_METHOD']==='POST'&&!hash_equals($_SESSION['t'],$_POST['t']??''))die('Invalid request token.');}
function need($role){if(($_SESSION['role']??'')!==$role){header('Location: login.php');exit;}}
function notify($u,$m){ex("INSERT INTO notifications(user_id,message) VALUES(?,?)",'is',$u,$m);}
function fare($type,$a,$b){$r=q("SELECT * FROM fare_rates WHERE vehicle_type=?",'s',$type)[0]??null;if(!$r)return null;$d=q("SELECT distance_km FROM routes WHERE from_b=? AND to_b=?",'ii',$a,$b)[0]['distance_km']??null;return round($r['base_fare']+($d?$d*$r['per_km']:0),2);}
function top($title){
$r=$_SESSION['role']??'';
echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>'.e($title).' | BAYUGO</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--green:#1b6b3a;--green-dark:#0f4023;--green-soft:#edf7f1;--ink:#17331f;--muted:#688071;--line:#dbe8df}
*{box-sizing:border-box}body{min-height:100vh;background:#f5f8f6;color:#21372a;overflow-x:hidden;font-family:Inter,Segoe UI,Arial,sans-serif}
.app-navbar{position:sticky;top:0;z-index:1030;height:72px;background:rgba(15,64,35,.96);border-bottom:1px solid rgba(255,255,255,.08);backdrop-filter:blur(14px)}
.navbar-brand{display:inline-flex;align-items:center;gap:.65rem;color:#fff!important}.navbar-brand img{width:46px;height:46px;object-fit:contain}.navbar-brand span{font-size:1.08rem;letter-spacing:.03em}
.nav-link{color:rgba(255,255,255,.78)!important;font-weight:600}.nav-link:hover,.nav-link.active{color:#fff!important}.nav-avatar{width:38px;height:38px;display:grid;place-items:center;border-radius:50%;background:#fff;color:var(--green-dark);font-weight:800}
.app-main{padding:32px 0 48px}.page-heading{display:flex;align-items:end;justify-content:space-between;gap:16px;margin-bottom:24px}.page-heading h1{margin:0;color:var(--ink);font-size:clamp(1.75rem,3vw,2.35rem);font-weight:800}.page-heading p{margin:6px 0 0;color:var(--muted)}
.card{border:1px solid var(--line)!important;border-radius:18px!important;box-shadow:0 10px 30px rgba(20,72,42,.055)}.card-header-clean{border-bottom:1px solid var(--line);background:transparent;padding:18px 20px}.card-body-clean{padding:20px}
.btn-g{background:var(--green)!important;border:0!important;color:#fff!important;min-height:46px;border-radius:11px!important;font-weight:700}.btn-g:hover{background:var(--green-dark)!important}.btn-outline-g{border:1px solid #b9d0c1!important;color:var(--green)!important;background:#fff!important;border-radius:11px!important;font-weight:700}.btn-outline-g:hover{background:var(--green-soft)!important;color:var(--green-dark)!important}
.form-control,.form-select{min-height:48px;border:1px solid var(--line);border-radius:11px}.form-control:focus,.form-select:focus{border-color:#66a47b;box-shadow:0 0 0 .22rem rgba(27,107,58,.11)}
.stat-card{height:100%;padding:18px;border:1px solid var(--line);border-radius:16px;background:#fff}.stat-card .stat-label{color:var(--muted);font-size:.84rem;font-weight:700}.stat-card .stat-value{display:block;margin-top:5px;color:var(--ink);font-size:1.5rem;font-weight:800}
.status-badge{display:inline-flex;align-items:center;padding:.38rem .65rem;border-radius:999px;background:#edf7f1;color:#1b6b3a;font-size:.78rem;font-weight:800}.status-badge.warning{background:#fff4d6;color:#805600}.status-badge.danger{background:#fdecec;color:#a32626}
.modern-table{margin:0}.modern-table thead th{border-bottom:1px solid var(--line);background:#fafcfb;color:var(--muted);font-size:.78rem;text-transform:uppercase;letter-spacing:.04em}.modern-table td{padding:14px 12px;vertical-align:middle}.table-responsive{border-radius:14px}
.booking-item{border:1px solid var(--line);border-radius:15px;background:#fff;padding:16px}.booking-item+.booking-item{margin-top:12px}.booking-route{color:var(--ink);font-weight:800}.booking-meta{color:var(--muted);font-size:.86rem}.empty-state{padding:38px 20px;text-align:center;border:1px dashed #bed0c4;border-radius:16px;background:#fff;color:var(--muted)}
.hero{margin:-32px 0 0;min-height:520px;display:flex;align-items:center;background:linear-gradient(135deg,rgba(15,64,35,.97),rgba(27,107,58,.88));color:#fff}.hero h1,.hero h2{color:#fff}.hero p{color:rgba(255,255,255,.78)}.feature-card{height:100%;padding:24px}.feature-icon{width:44px;height:44px;display:grid;place-items:center;border-radius:12px;background:var(--green-soft);color:var(--green);font-size:1.1rem;font-weight:800}
@media(max-width:767.98px){.app-navbar{height:auto}.navbar-collapse{padding:12px 0}.app-main{padding:24px 0 36px}.page-heading{align-items:start}.hero{margin-top:-24px;min-height:460px;text-align:center}}
</style></head><body>
<nav class="navbar navbar-expand-md app-navbar navbar-dark"><div class="container">
<a class="navbar-brand fw-bold" href="index.php"><img src="logo.php" alt="BAYUGO"><span>BAYUGO</span></a>
<button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#appNav"><span class="navbar-toggler-icon"></span></button>
<div id="appNav" class="collapse navbar-collapse"><ul class="navbar-nav ms-auto align-items-md-center gap-md-2">';
if($r){
$initial=strtoupper(substr($_SESSION['name']??'U',0,1));
echo '<li class="nav-item"><a class="nav-link" href="'.$r.'.php">Dashboard</a></li><li class="nav-item"><a class="nav-link" href="logout.php"><span class="nav-avatar me-md-2 d-inline-grid">'.e($initial).'</span>Log out</a></li>';
}else{
echo '<li class="nav-item"><a class="nav-link" href="login.php">Log in</a></li><li class="nav-item"><a class="btn btn-light btn-sm px-3" href="register.php">Create account</a></li>';
}
echo '</ul></div></div></nav><main class="app-main"><div class="container">';
}
function bottom(){echo '</div></main><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>';}
