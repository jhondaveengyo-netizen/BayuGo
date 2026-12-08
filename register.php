<?php
require 'inc.php';
chk();
$err='';
$role=($_POST['role']??$_GET['role']??'passenger')==='driver'?'driver':'passenger';
if($_SERVER['REQUEST_METHOD']==='POST'){
$n=trim($_POST['name']??'');$em=trim($_POST['email']??'');$ph=trim($_POST['phone']??'');$pw=$_POST['password']??'';
if(strlen($n)<2||!filter_var($em,FILTER_VALIDATE_EMAIL)||!preg_match('/^[0-9+\- ]{7,15}$/',$ph)||strlen($pw)<8)$err='Check your details. Password needs 8+ characters.';
elseif(q("SELECT id FROM users WHERE email=?",'s',$em))$err='That email is already registered.';
elseif($role==='driver'&&(trim($_POST['license']??'')===''||trim($_POST['plate']??'')===''))$err='Drivers must enter license and plate numbers.';
else{$id=ex("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)",'sssss',$n,$em,$ph,password_hash($pw,PASSWORD_DEFAULT),$role);
if($role==='passenger')ex("INSERT INTO passengers(user_id) VALUES(?)",'i',$id);
else{$vt=($_POST['vtype']??'')==='Habal-habal'?'Habal-habal':'Tricycle';ex("INSERT INTO drivers(user_id,license_no) VALUES(?,?)",'is',$id,trim($_POST['license']));ex("INSERT INTO vehicles(driver_id,type,plate_no,body_no) VALUES(?,?,?,?)",'isss',$id,$vt,trim($_POST['plate']),trim($_POST['body']));}
header('Location: login.php?ok=1');exit;}
}
top('Register');
?>
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="page-heading">
            <div><h1>Create your account</h1><p>Join BAYUGO as a passenger or driver.</p></div>
        </div>
        <div class="card">
            <div class="card-body p-4 p-md-5">
                <?php if($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
                <div class="d-flex gap-2 mb-4">
                    <a class="btn <?= $role==='passenger'?'btn-g':'btn-outline-g' ?> flex-grow-1" href="register.php?role=passenger">Passenger</a>
                    <a class="btn <?= $role==='driver'?'btn-g':'btn-outline-g' ?> flex-grow-1" href="register.php?role=driver">Driver</a>
                </div>
                <form method="post">
                    <?= tok() ?><input type="hidden" name="role" value="<?= e($role) ?>">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-semibold">Full name</label><input class="form-control" name="name" value="<?= e($_POST['name']??'') ?>" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Email address</label><input class="form-control" type="email" name="email" value="<?= e($_POST['email']??'') ?>" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Mobile number</label><input class="form-control" name="phone" value="<?= e($_POST['phone']??'') ?>" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Password</label><input class="form-control" type="password" name="password" minlength="8" placeholder="8+ characters" required></div>
                        <?php if($role==='driver'): ?>
                        <div class="col-md-6"><label class="form-label fw-semibold">License number</label><input class="form-control" name="license" value="<?= e($_POST['license']??'') ?>" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Vehicle type</label><select class="form-select" name="vtype"><option>Tricycle</option><option <?= ($_POST['vtype']??'')==='Habal-habal'?'selected':'' ?>>Habal-habal</option></select></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Plate number</label><input class="form-control" name="plate" value="<?= e($_POST['plate']??'') ?>" required></div>
                        <div class="col-md-6"><label class="form-label fw-semibold">Body / franchise number</label><input class="form-control" name="body" value="<?= e($_POST['body']??'') ?>"></div>
                        <div class="col-12"><div class="alert alert-light border mb-0">Your account will need admin verification before accepting rides.</div></div>
                        <?php endif; ?>
                        <div class="col-12"><button class="btn btn-g w-100">Create <?= $role ?> account</button></div>
                    </div>
                </form>
                <p class="text-center text-secondary mt-4 mb-0">Already have an account? <a class="fw-bold text-decoration-none" href="login.php">Log in</a></p>
            </div>
        </div>
    </div>
</div>
<?php bottom(); ?>
