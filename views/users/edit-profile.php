<?php
$pageTitle = 'Edit Profile';
$pageNote = 'Update your personal information';
$menu = 'profile';
$showRole = false;
$passwordRequired = false;
$lockArea = $user['role'] === 'Area Coordinator';
$scripts = ['password.js', 'user-form.js', 'picture.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=profile_edit" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save Changes</button>
            <a href="index.php?action=profile" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
