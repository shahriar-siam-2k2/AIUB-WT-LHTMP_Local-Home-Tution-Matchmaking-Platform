<?php
$pageTitle = 'My Reviews';
$pageNote = 'Reviews you wrote for your tutors';
$menu = 'reviews';
$messages = [
    'created' => 'Your review was saved.',
    'updated' => 'Your review was updated.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header">
        <h3>Submitted Reviews</h3>
        <a href="index.php?action=review_create" class="btn-primary">+ Write a Review</a>
    </div>
    <div class="review-list">
        <?php if (!$reviews): ?>
            <p class="empty-state">You have not written a review yet.</p>
        <?php endif; ?>
        <?php foreach ($reviews as $review): ?>
            <article class="review-item">
                <strong><?= htmlspecialchars($review['title']) ?></strong>
                <span class="stars"><?= showStars($review['rating']) ?></span>
                <p class="text-muted"><?= htmlspecialchars($review['tutor_name'] . ' - ' . $review['subject'] . ', ' . showDate($review['session_date'])) ?></p>
                <p><?= htmlspecialchars($review['comments']) ?></p>
                <?php if ($review['reply'] !== ''): ?>
                    <p class="review-reply">Tutor reply: <?= htmlspecialchars($review['reply']) ?></p>
                <?php endif; ?>
                <?php if ($review['status'] === 'Visible'): ?>
                    <a href="index.php?action=review_edit&id=<?= (int) $review['id'] ?>" class="btn-secondary">Edit</a>
                <?php else: ?>
                    <?= badge($review['status']) ?>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
