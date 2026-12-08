<?php
require 'inc.php';
chk();
$err = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $u = q("SELECT * FROM users WHERE email=?", 's', $email)[0] ?? null;
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $u['id'];
        $_SESSION['role'] = $u['role'];
        $_SESSION['name'] = $u['name'];
        header('Location: ' . $u['role'] . '.php');
        exit;
    }
    $err = 'Wrong email or password.';
}

top('Log in');
?>
<style>
.login-page {
    max-width: 980px;
    margin: 18px auto 8px;
}
.login-card {
    overflow: hidden;
    border: 0;
    border-radius: 24px;
    box-shadow: 0 20px 55px rgba(15, 64, 35, .12);
}
.login-brand {
    min-height: 530px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 44px 40px;
    color: #fff;
    background:
        radial-gradient(circle at 85% 15%, rgba(255,255,255,.14), transparent 22%),
        linear-gradient(145deg, #0f4023 0%, #1b6b3a 100%);
}
.login-brand h1,
.login-brand h2,
.login-brand p {
    color: #fff;
}
.login-brand-badge {
    width: 112px;
    height: 112px;
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 50%;
    background: rgba(255,255,255,.12);
    overflow: hidden;
}
.login-brand-badge img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.login-form-wrap {
    display: flex;
    align-items: center;
    padding: 44px 52px;
    background: #fff;
}
.login-form-wrap form {
    width: 100%;
}
.login-form-wrap .form-control {
    height: 52px;
    border: 1px solid #dbe7df;
    border-radius: 12px;
    padding-left: 16px;
}
.login-form-wrap .form-control:focus {
    border-color: #1b6b3a;
    box-shadow: 0 0 0 .24rem rgba(27,107,58,.11);
}
.password-field {
    position: relative;
}
.password-field .form-control {
    padding-right: 78px;
}
.password-toggle {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    border: 0;
    background: transparent;
    color: #55705f;
    font-size: 13px;
    font-weight: 700;
}
.login-submit {
    height: 52px;
    border: 0;
    border-radius: 12px;
    font-weight: 700;
}
.login-register {
    color: #1b6b3a;
    font-weight: 700;
    text-decoration: none;
}
.login-register:hover {
    color: #0f4023;
    text-decoration: underline;
}
.login-alert {
    border: 0;
    border-radius: 12px;
}
@media (max-width: 767.98px) {
    .login-page { margin-top: 0; }
    .login-brand {
        min-height: 220px;
        padding: 28px;
    }
    .login-brand .brand-copy { margin-top: 32px; }
    .login-form-wrap { padding: 32px 24px; }
}
</style>

<div class="login-page">
    <div class="card login-card">
        <div class="row g-0">
            <div class="col-md-5">
                <div class="login-brand">
                    <div class="login-brand-badge" aria-label="BAYUGO logo">
                        <img src="logo.php" alt="BAYUGO logo">
                    </div>
                    <div class="brand-copy">
                        <h1 class="h2 fw-bold mb-3">Welcome back</h1>
                        <p class="mb-0 opacity-75">Book your next ride and keep Bayugo moving.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="login-form-wrap h-100">
                    <form method="post">
                        <div class="mb-4">
                            <h2 class="h3 fw-bold mb-2">Log in</h2>
                            <p class="text-secondary mb-0">Enter your account details to continue.</p>
                        </div>

                        <?= tok() ?>

                        <?php if (isset($_GET['logged_out'])): ?>
                            <div class="alert alert-success login-alert mb-3" role="status">
                                You have been logged out successfully.
                            </div>
                        <?php endif; ?>

                        <?php if (isset($_GET['ok'])): ?>
                            <div class="alert alert-success login-alert mb-3" role="status">
                                Account created. Please log in.
                            </div>
                        <?php endif; ?>

                        <?php if ($err): ?>
                            <div class="alert alert-danger login-alert mb-3" role="alert">
                                <?= e($err) ?>
                                <div class="small mt-2">If you are using the local demo admin account, you can check or reset it from <a href="install.php">Demo setup</a>.</div>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label fw-semibold" for="email">Email address</label>
                            <input class="form-control" id="email" type="email" name="email"
                                   value="<?= e($email) ?>" placeholder="name@example.com"
                                   autocomplete="email" autofocus required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold" for="password">Password</label>
                            <div class="password-field">
                                <input class="form-control" id="password" type="password" name="password"
                                       placeholder="Enter your password" autocomplete="current-password" required>
                                <button class="password-toggle" type="button" aria-controls="password"
                                        aria-label="Show password">Show</button>
                            </div>
                        </div>

                        <button class="btn btn-g login-submit w-100" type="submit">Log in</button>

                        <p class="text-center mt-4 mb-0 text-secondary">
                            New to BAYUGO?
                            <a class="login-register" href="register.php">Create an account</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelector('.password-toggle')?.addEventListener('click', function () {
    const password = document.querySelector('#password');
    const showing = password.type === 'text';
    password.type = showing ? 'password' : 'text';
    this.textContent = showing ? 'Show' : 'Hide';
    this.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
});
</script>
<?php bottom(); ?>
