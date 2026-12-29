<?php
$pageTitle = 'Student Reviews';
$pageNote = 'Read, answer and report reviews';
$menu = 'reviews';
$messages = [
    'replied' => 'Your reply was saved.',
    'reported' => 'The review was reported to the admin.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block rating-overview-box">
    <div class="rating-score-large">
        <h2><?= htmlspecialchars($average['rating']) ?></h2>
        <p class="stars"><?= showStars((int) round($average['rating'])) ?></p>
        <p class="text-muted"><?= (int) $average['reviews'] ?> reviews</p>
    </div>
    <div>
        <?php foreach ($counts as $stars => $total): ?>
            <div class="rating-bar-row">
                <span><?= $stars ?> star</span>
                <progress value="<?= $total ?>" max="<?= $average['reviews'] > 0 ? (int) $average['reviews'] : 1 ?>"></progress>
                <span><?= $total ?></span>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-block">
    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="action" value="reviews">
        <select name="rating">
            <option value="">All Ratings</option>
            <?= options(['5', '4', '3', '2', '1'], $rating) ?>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
    </form>
    <div class="review-list">
        <?php if (!$reviews): ?>
            <p class="empty-state">No review was found.</p>
        <?php endif; ?>
        <?php foreach ($reviews as $review): ?>
            <article class="review-item">
                <strong><?= htmlspecialchars($review['title']) ?></strong>
                <span class="stars"><?= showStars($review['rating']) ?></span>
                <p class="text-muted">
                    <?= htmlspecialchars($review['student_name'] . ' (' . $review['student_grade'] . ') - ' . $review['subject'] . ', ' . showDate($review['session_date'])) ?>
                </p>
                <p><?= htmlspecialchars($review['comments']) ?></p>
                <?php if ($review['reply'] !== ''): ?>
                    <p class="review-reply">Your reply: <?= htmlspecialchars($review['reply']) ?></p>
                <?php endif; ?>
                <a href="index.php?action=review_reply&id=<?= (int) $review['id'] ?>" class="btn-secondary"><?= $review['reply'] === '' ? 'Reply' : 'Edit Reply' ?></a>
                <a href="index.php?action=review_report&id=<?= (int) $review['id'] ?>" class="btn-danger">Report</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
