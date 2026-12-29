<?php
$pageTitle = 'Reply to Review';
$pageNote = $review['student_name'] . ' - ' . $review['subject'];
$menu = 'reviews';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <p class="form-summary"><strong><?= htmlspecialchars($review['title']) ?></strong><br><?= htmlspecialchars($review['comments']) ?></p>
    <form method="POST" action="index.php?action=review_reply&id=<?= (int) $review['id'] ?>" novalidate>
        <?= csrfField() ?>
        <div class="form-group">
            <label for="reply">Your Reply <span class="req">*</span></label>
            <textarea id="reply" name="reply" rows="4"><?= htmlspecialchars($reply) ?></textarea>
            <?php if (isset($errors['reply'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['reply']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save Reply</button>
            <a href="index.php?action=reviews" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
