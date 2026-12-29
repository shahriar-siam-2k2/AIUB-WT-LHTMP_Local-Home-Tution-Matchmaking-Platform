<?php
$pageTitle = 'Tutor Profile';
$pageNote = $tutor['full_name'];
$menu = 'tutors';
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block profile-card-layout">
    <div class="profile-summary-box">
        <img src="<?= htmlspecialchars(pictureUrl($tutor['picture'])) ?>" alt="Profile picture" class="avatar-large">
        <h2><?= htmlspecialchars($tutor['full_name']) ?></h2>
        <p class="text-muted"><?= htmlspecialchars($tutor['detailed_grade']) ?></p>
        <p class="stars"><?= htmlspecialchars($average['rating']) ?> / 5 (<?= (int) $average['reviews'] ?> reviews)</p>
    </div>
    <div class="profile-info-grid">
        <div><span>Location</span><strong><?= htmlspecialchars($tutor['area'] . ', ' . $tutor['division']) ?></strong></div>
        <div><span>Gender</span><strong><?= htmlspecialchars($tutor['gender']) ?></strong></div>
        <div><span>Grade</span><strong><?= htmlspecialchars($tutor['grade']) ?></strong></div>
        <div><span>Member Since</span><strong><?= htmlspecialchars(showDate($tutor['created_at'])) ?></strong></div>
    </div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Subjects and Fees</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Subject</th><th>Class</th><th>Curriculum</th><th>Mode</th><th>Fee / Month</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($subjects as $subject): ?>
                    <?php if ($subject['status'] === 'Approved'): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($subject['name']) ?></strong><br>
                                <small><?= htmlspecialchars($subject['description']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($subject['level']) ?></td>
                            <td><?= htmlspecialchars($subject['curriculum']) ?></td>
                            <td><?= htmlspecialchars($subject['mode']) ?></td>
                            <td>৳<?= (int) $subject['fee'] ?></td>
                            <td><a href="index.php?action=booking_create&subject_id=<?= (int) $subject['id'] ?>" class="btn-primary">Book Session</a></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Student Reviews</h3></div>
    <div class="review-list">
        <?php if (!$reviews): ?>
            <p class="empty-state">This tutor has no review yet.</p>
        <?php endif; ?>
        <?php foreach ($reviews as $review): ?>
            <article class="review-item">
                <strong><?= htmlspecialchars($review['title']) ?></strong>
                <span class="stars"><?= showStars($review['rating']) ?></span>
                <p class="text-muted"><?= htmlspecialchars($review['student_name'] . ' - ' . $review['subject']) ?></p>
                <p><?= htmlspecialchars($review['comments']) ?></p>
                <?php if ($review['reply'] !== ''): ?>
                    <p class="review-reply">Tutor reply: <?= htmlspecialchars($review['reply']) ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
