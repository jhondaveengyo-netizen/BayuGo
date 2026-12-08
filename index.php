<?php
require 'inc.php';
top('Home');
?>
</div></main>
<style>
.hero-logo-wrap {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 24px;
}
.hero-logo {
    display: block;
    width: min(100%, 410px);
    aspect-ratio: 1;
    object-fit: contain;
    border: 8px solid rgba(255,255,255,.92);
    border-radius: 30px;
    background: #fff;
    box-shadow: 0 24px 70px rgba(0,0,0,.24);
}
@media (max-width: 991.98px) {
    .hero-logo-wrap { padding: 28px 12px 0; }
    .hero-logo { width: min(72vw, 330px); border-width: 6px; border-radius: 24px; }
}
</style>
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge rounded-pill text-bg-light mb-3 px-3 py-2">Bayugan City's ride community</span>
                <h1 class="display-4 fw-bold mb-3">Sakay Na, Tara Na!</h1>
                <p class="lead mb-4">Connecting every barangay, one ride at a time.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-light btn-lg px-4" href="register.php">Book a ride</a>
                    <a class="btn btn-outline-light btn-lg px-4" href="register.php?role=driver">Drive with BAYUGO</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-logo-wrap">
                    <img class="hero-logo" src="logo.php" alt="BAYUGO logo featuring local rides">
                </div>
            </div>
        </div>
    </div>
</section>
<main class="app-main"><div class="container">
    <div class="page-heading">
        <div>
            <h1>Everything you need for the road</h1>
            <p>Simple, reliable local transport built for Bayugan.</p>
        </div>
    </div>
    <div class="row g-3">
        <?php
        $features=[
            ['01','Barangay directory','Browse pickup areas across Bayugan City.'],
            ['02','Landmark pickup','Pick up and drop off at familiar local landmarks.'],
            ['03','Choose your ride','Select a tricycle or habal-habal.'],
            ['04','Fare estimate','Know the fare before you confirm.'],
            ['05','Scheduled rides','Reserve a ride for a later time.'],
            ['06','Safety center','Report incidents and lost belongings.']
        ];
        foreach($features as $f):
        ?>
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card feature-card">
                <div class="feature-icon mb-3"><?= $f[0] ?></div>
                <h5 class="fw-bold"><?= e($f[1]) ?></h5>
                <p class="text-secondary mb-0"><?= e($f[2]) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div></main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
