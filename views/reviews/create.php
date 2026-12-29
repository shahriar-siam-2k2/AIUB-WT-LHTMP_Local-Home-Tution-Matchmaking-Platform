<?php
$pageTitle = 'Write a Review';
$pageNote = 'You can review every completed session once';
$menu = 'reviews';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <?php if (!$sessions): ?>
        <p class="empty-state">You have no completed session without a review.</p>
        <a href="index.php?action=reviews" class="btn-secondary">Back</a>
    <?php else: ?>
        <form method="POST" action="index.php?action=review_create" novalidate>
            <?= csrfField() ?>
            <div class="form-group">
                <label for="booking_id">Completed Session <span class="req">*</span></label>
                <select id="booking_id" name="booking_id">
                    <option value="">Select a session</option>
                    <?php foreach ($sessions as $session): ?>
                        <option value="<?= (int) $session['id'] ?>" <?= $session['id'] === $bookingId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($session['tutor_name'] . ' - ' . $session['subject'] . ', ' . showDate($session['session_date'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['booking_id'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['booking_id']) ?></small>
                <?php endif; ?>
            </div>
            <?php require __DIR__ . '/form-fields.php'; ?>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit Review</button>
                <a href="index.php?action=reviews" class="btn-secondary">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
