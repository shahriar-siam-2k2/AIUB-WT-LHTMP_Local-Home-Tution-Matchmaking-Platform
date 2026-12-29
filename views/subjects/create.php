<?php
$pageTitle = 'Add Subject';
$pageNote = 'A new subject is checked by the area coordinator';
$menu = 'subjects';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=subject_create" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save Subject</button>
            <a href="index.php?action=subjects" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
