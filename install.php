<?php
require 'inc.php';
chk();

$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
if (!$isLocal) {
    http_response_code(403);
    exit('Demo setup is only available from localhost.');
}

$resetMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['act'] ?? '') === 'reset_admin') {
    $hash = password_hash('Demo12345', PASSWORD_DEFAULT);
    $admin = q("SELECT id FROM users WHERE email=?", 's', 'admin@bayugo.test')[0] ?? null;

    if ($admin) {
        ex("UPDATE users SET password=?,role='admin' WHERE id=?", 'si', $hash, $admin['id']);
    } else {
        ex("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)", 'sssss',
            'Demo Admin', 'admin@bayugo.test', '0000000000', $hash, 'admin');
    }

    $resetMessage = 'Demo admin password reset successfully.';
}

$demo=[
    ['Demo Admin','admin@bayugo.test','admin'],
    ['Demo Passenger','passenger@bayugo.test','passenger'],
    ['Demo Driver','driver@bayugo.test','driver']
];
$created=0;

foreach($demo as $u){
    if(q("SELECT id FROM users WHERE email=?",'s',$u[1]))continue;
    $id=ex("INSERT INTO users(name,email,phone,password,role) VALUES(?,?,?,?,?)",'sssss',$u[0],$u[1],'0000000000',password_hash('Demo12345',PASSWORD_DEFAULT),$u[2]);
    $created++;
    if($u[2]==='passenger')ex("INSERT INTO passengers(user_id) VALUES(?)",'i',$id);
    if($u[2]==='driver'){
        ex("INSERT INTO drivers(user_id,license_no,status) VALUES(?,'DEMO-0000','Verified')",'i',$id);
        ex("INSERT INTO vehicles(driver_id,type,plate_no) VALUES(?,'Tricycle','DEMO-000')",'i',$id);
    }
}

top('Demo setup');
?>
<div class="row justify-content-center">
    <div class="col-12 col-md-7 col-lg-5">
        <div class="card text-center">
            <div class="card-body p-4 p-md-5">
                <img src="logo.php" alt="BAYUGO" style="width:112px;height:112px;object-fit:contain">
                <h1 class="h3 fw-bold mt-3">Demo setup</h1>
                <?php if($resetMessage): ?>
                    <div class="alert alert-success"><?= e($resetMessage) ?></div>
                <?php endif; ?>
                <p class="text-secondary">
                    <?= $created ?> missing demo account<?= $created==1?'':'s' ?> created.
                    Existing accounts are kept unchanged.
                </p>
                <div class="rounded-3 bg-light p-3 text-start mb-3">
                    <div><strong>Admin email:</strong> admin@bayugo.test</div>
                    <div><strong>Demo password:</strong> Demo12345</div>
                    <p class="small text-secondary mt-2 mb-0">Use the reset button if the existing demo admin password is not working.</p>
                </div>
                <div class="d-grid gap-2 mt-4">
                    <form method="post">
                        <?= tok() ?>
                        <input type="hidden" name="act" value="reset_admin">
                        <button class="btn btn-outline-g w-100" type="submit">Reset demo admin password</button>
                    </form>
                    <a class="btn btn-g" href="login.php">Continue to log in</a>
                    <a class="btn btn-outline-g" href="index.php">View website</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php bottom(); ?>
