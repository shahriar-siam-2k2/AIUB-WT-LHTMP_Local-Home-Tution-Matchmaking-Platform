<?php
$pageTitle = 'Edit Review';
$pageNote = $review['tutor_name'] . ' - ' . $review['subject'];
$menu = 'reviews';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=review_edit&id=<?= (int) $review['id'] ?>" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Review</button>
            <a href="index.php?action=reviews" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
