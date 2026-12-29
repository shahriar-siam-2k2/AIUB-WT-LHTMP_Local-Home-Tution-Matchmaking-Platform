<?php
$pageTitle = 'Login';
$scripts = ['password.js'];
$messages = [
    'registered' => 'Your account was created. You can log in now.',
    'pending' => 'Your account was created. You can log in after it has been verified.',
    'logout' => 'You are logged out.',
];
require __DIR__ . '/../partials/auth-header.php';
?>
<section class="auth-card login-card">
    <div class="card-header">
        <h1>Local Home Tuition<br>Matchmaking Platform</h1>
        <p>Connecting Students &amp; Qualified Tutors</p>
        <div class="divider"></div>
    </div>

    <?php if (isset($errors['form'])): ?>
        <div class="alert error"><?= htmlspecialchars($errors['form']) ?></div>
    <?php elseif (!$errors && isset($messages[$_GET['success'] ?? ''])): ?>
        <div class="alert success"><?= htmlspecialchars($messages[$_GET['success']]) ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php?action=login" novalidate>
        <?= csrfField() ?>
        <div class="form-group">
            <label for="login">Email or Phone Number</label>
            <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>" placeholder="user@gmail.com or 017XXXXXXXX">
            <?php if (isset($errors['login'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['login']) ?></small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <div class="password-input-wrap">
                <input type="password" id="password" name="password" placeholder="Enter your password">
                <button type="button" class="btn-toggle-password" id="togglePassword">
                    <img src="assets/img/eye.svg" id="passwordIcon" alt="Show password">
                </button>
            </div>
            <?php if (isset($errors['password'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['password']) ?></small>
            <?php endif; ?>
        </div>

        <label class="check-label">
            <input type="checkbox" name="remember" value="1" <?= isset($_COOKIE['remember_user']) ? 'checked' : '' ?>>
            Remember my email or phone number
        </label>

        <div class="form-actions">
            <button type="submit" class="btn-login">Login</button>
            <button type="reset" class="btn-secondary">Clear</button>
        </div>

        <div class="or-divider"><span>OR</span></div>
        <a href="index.php?action=register" class="btn-register">Create New Account</a>
    </form>

    <div class="demo-credentials">
        <p class="demo-label">Demo Credentials (Email / Phone | Password)</p>
        <p><strong>Admin:</strong> simba@gmail.com / 01629054073 | simba</p>
        <p><strong>Coordinator:</strong> tbn@gmail.com / 01849239584 | tbn</p>
        <p><strong>Tutor:</strong> jerin@gmail.com / 01957495765 | jerin</p>
        <p><strong>Student:</strong> jui@gmail.com / 01284039498 | jui</p>
    </div>
</section>
<?php require __DIR__ . '/../partials/auth-footer.php'; ?>
