<?php
$pageTitle = 'Content Moderation';
$pageNote = 'Reviews reported by tutors';
$menu = 'moderation';
$messages = [
    'removed' => 'The review was removed.',
    'dismissed' => 'The report was dismissed.',
];
$problems = ['note' => 'Write a moderator note (maximum 300 characters) before you close a report.'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Reported Reviews</h3><span class="badge"><?= count($reports) ?></span></div>
    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="action" value="moderation">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search review or reporter">
        <select name="severity">
            <option value="">All Severities</option>
            <?= options(Report::SEVERITIES, $severity) ?>
        </select>
        <select name="status">
            <option value="">All Statuses</option>
            <?= options(Report::STATUSES, $status) ?>
        </select>
        <button type="submit" class="btn-primary">Search</button>
    </form>
    <div class="review-list">
        <?php if (!$reports): ?>
            <p class="empty-state">No report was found.</p>
        <?php endif; ?>
        <?php foreach ($reports as $report): ?>
            <article class="review-item">
                <strong><?= htmlspecialchars($report['title']) ?></strong>
                <span class="stars"><?= showStars($report['rating']) ?></span>
                <?= badge($report['severity']) ?> <?= badge($report['status']) ?>
                <p><?= htmlspecialchars($report['comments']) ?></p>
                <p class="text-muted">
                    Written by <?= htmlspecialchars($report['author_name']) ?>, reported by <?= htmlspecialchars($report['reporter_name']) ?>
                    on <?= htmlspecialchars(showDate($report['created_at'])) ?>
                </p>
                <p class="review-reply">Reason: <?= htmlspecialchars($report['reason']) ?></p>
                <?php if ($report['status'] === 'Pending'): ?>
                    <form method="POST" action="index.php?action=report_close" class="inline-form">
                        <?= csrfField() ?>
                        <input type="hidden" name="id" value="<?= (int) $report['id'] ?>">
                        <input type="text" name="moderator_note" placeholder="Moderator note (required)" maxlength="300">
                        <button type="submit" name="status" value="Removed" class="btn-danger">Remove Review</button>
                        <button type="submit" name="status" value="Dismissed" class="btn-secondary">Dismiss Report</button>
                    </form>
                <?php else: ?>
                    <p>Moderator note: <?= htmlspecialchars($report['moderator_note']) ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
