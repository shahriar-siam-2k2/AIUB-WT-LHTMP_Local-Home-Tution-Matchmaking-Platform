<?php
$pageTitle = 'Reschedule Session';
$pageNote = 'The tutor has to confirm the new time';
$menu = 'bookings';
$scripts = ['booking-form.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=booking_edit&id=<?= (int) $booking['id'] ?>" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save New Time</button>
            <a href="index.php?action=bookings" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
