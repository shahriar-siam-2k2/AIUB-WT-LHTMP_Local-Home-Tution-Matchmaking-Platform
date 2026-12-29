<?php
$pageTitle = 'Add User';
$pageNote = 'Create an account for any role';
$menu = 'users';
$showStatus = true;
$scripts = ['password.js', 'user-form.js', 'picture.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=user_create" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save User</button>
            <a href="index.php?action=users" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
