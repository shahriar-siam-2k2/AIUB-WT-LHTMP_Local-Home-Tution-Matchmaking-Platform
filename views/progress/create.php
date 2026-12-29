<?php
$pageTitle = 'Log Progress';
$pageNote = 'Every completed session has one progress log';
$menu = 'progress';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <?php if (!$sessions): ?>
        <p class="empty-state">You have no completed session without a progress log.</p>
        <a href="index.php?action=progress" class="btn-secondary">Back</a>
    <?php else: ?>
        <form method="POST" action="index.php?action=progress_create" novalidate>
            <?= csrfField() ?>
            <div class="form-group">
                <label for="booking_id">Completed Session <span class="req">*</span></label>
                <select id="booking_id" name="booking_id">
                    <option value="">Select a session</option>
                    <?php foreach ($sessions as $session): ?>
                        <option value="<?= (int) $session['id'] ?>" <?= $session['id'] === $bookingId ? 'selected' : '' ?>>
                            <?= htmlspecialchars($session['student_name'] . ' - ' . $session['subject'] . ', ' . showDate($session['session_date'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['booking_id'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['booking_id']) ?></small>
                <?php endif; ?>
            </div>
            <?php require __DIR__ . '/form-fields.php'; ?>
            <div class="form-actions">
                <button type="submit" class="btn-primary">Save Progress</button>
                <a href="index.php?action=progress" class="btn-secondary">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
