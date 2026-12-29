<?php
$pageTitle = 'Edit User';
$pageNote = $user['full_name'];
$menu = 'users';
$showStatus = true;
$passwordRequired = false;
$scripts = ['password.js', 'user-form.js', 'picture.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=user_edit&id=<?= (int) $user['id'] ?>" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Update User</button>
            <a href="index.php?action=users" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
