<?php
require 'inc.php';
chk();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 3600,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
    header('Location: login.php?logged_out=1');
    exit;
}

$name = $_SESSION['name'] ?? 'there';
$cancelUrl = isset($_SESSION['role']) ? $_SESSION['role'] . '.php' : 'index.php';
top('Log out');
?>
<style>
.logout-page {
    min-height: calc(100vh - 140px);
    display: grid;
    place-items: center;
}
.logout-card {
    width: min(100%, 460px);
    border: 0;
    border-radius: 24px;
    box-shadow: 0 20px 55px rgba(15, 64, 35, .12);
}
.logout-body {
    padding: 44px 40px 36px;
}
.logout-icon {
    width: 92px;
    height: 92px;
    display: grid;
    place-items: center;
    margin: 0 auto 22px;
    border: 1px solid rgba(15, 64, 35, .08);
    border-radius: 50%;
    background: #e8f5ec;
}
.logout-icon img {
    width: 72px;
    height: 72px;
    object-fit: contain;
}
.logout-button {
    height: 50px;
    border-radius: 12px;
    font-weight: 700;
}
.logout-danger {
    border: 0;
    background: #b42318;
}
.logout-danger:hover {
    background: #8f1d14;
}
.logout-secondary {
    border: 1px solid #dbe7df;
    color: #24412e;
    background: #fff;
}
.logout-secondary:hover {
    border-color: #1b6b3a;
    background: #f5faf7;
    color: #0f4023;
}
@media (max-width: 575.98px) {
    .logout-page {
        align-items: start;
        min-height: auto;
        padding-top: 28px;
    }
    .logout-body {
        padding: 32px 22px 24px;
    }
}
</style>

<main class="logout-page">
    <div class="card logout-card">
        <div class="logout-body text-center">
            <div class="logout-icon" aria-label="BAYUGO">
                <img src="logo.php" alt="BAYUGO logo">
            </div>
            <h1 class="h3 fw-bold mb-2">Ready to leave?</h1>
            <p class="text-secondary mb-4">
                <?= e($name) ?>, are you sure you want to log out of your BAYUGO account?
            </p>

            <form method="post">
                <?= tok() ?>
                <button class="btn logout-danger logout-button text-white w-100 mb-2" type="submit">
                    Yes, log out
                </button>
                <a class="btn logout-secondary logout-button w-100" href="<?= e($cancelUrl) ?>">Cancel</a>
            </form>
        </div>
    </div>
</main>
<?php bottom(); ?>
