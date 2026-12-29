<?php
$pageTitle = 'Book a Session';
$pageNote = 'The tutor confirms your request';
$menu = 'tutors';
$scripts = ['booking-form.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=booking_create&subject_id=<?= (int) $subject['id'] ?>" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Send Request</button>
            <a href="index.php?action=tutor_show&id=<?= (int) $subject['tutor_id'] ?>" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
