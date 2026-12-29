<?php
$pageTitle = 'Registration';
$scripts = ['password.js', 'user-form.js', 'picture.js'];
require __DIR__ . '/../partials/auth-header.php';
?>
<section class="auth-card">
    <div class="card-header">
        <h1>Create New Account</h1>
        <p>Join the Local Home Tuition Matchmaking Platform</p>
        <div class="divider"></div>
    </div>

    <?php require __DIR__ . '/../partials/alerts.php'; ?>

    <form method="POST" action="index.php?action=register" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/../users/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Register Account</button>
            <a href="index.php?action=register" class="btn-secondary">Clear</a>
            <a href="index.php?action=login" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/auth-footer.php'; ?>
