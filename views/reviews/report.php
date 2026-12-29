<?php
$pageTitle = 'Report Review';
$pageNote = $review['student_name'] . ' - ' . $review['subject'];
$menu = 'reviews';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <p class="form-summary"><strong><?= htmlspecialchars($review['title']) ?></strong><br><?= htmlspecialchars($review['comments']) ?></p>
    <form method="POST" action="index.php?action=review_report&id=<?= (int) $review['id'] ?>" novalidate>
        <?= csrfField() ?>
        <div class="form-group">
            <label for="severity">Severity <span class="req">*</span></label>
            <select id="severity" name="severity">
                <option value="">Select Severity</option>
                <?= options(Report::SEVERITIES, $old['severity']) ?>
            </select>
            <?php if (isset($errors['severity'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['severity']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="reason">Reason <span class="req">*</span></label>
            <textarea id="reason" name="reason" rows="4"><?= htmlspecialchars($old['reason']) ?></textarea>
            <?php if (isset($errors['reason'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['reason']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-danger">Report to Admin</button>
            <a href="index.php?action=reviews" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
