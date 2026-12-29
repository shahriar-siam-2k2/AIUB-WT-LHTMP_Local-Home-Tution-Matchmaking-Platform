<?php
$pageTitle = 'Student Dashboard';
$pageNote = 'Welcome, ' . $_SESSION['user']['full_name'];
$menu = 'index';
require __DIR__ . '/../partials/header.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Confirmed Sessions</p><strong><?= (int) $stats['confirmed'] ?></strong></div>
    <div class="stat-card"><p>Waiting for Tutor</p><strong><?= (int) $stats['pending'] ?></strong></div>
    <div class="stat-card"><p>Completed Sessions</p><strong><?= (int) $stats['completed'] ?></strong></div>
    <div class="stat-card"><p>Study Materials</p><strong><?= (int) $stats['materials'] ?></strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Quick Actions</h3></div>
    <div class="quick-actions-grid">
        <a href="index.php?action=tutors">🔍 Find Tutors</a>
        <a href="index.php?action=bookings">🕓 My Sessions</a>
        <a href="index.php?action=materials">📚 Study Materials</a>
        <a href="index.php?action=schedule">📅 My Schedule</a>
        <a href="index.php?action=messages">💬 Messages</a>
        <a href="index.php?action=review_create">⭐ Write a Review</a>
    </div>
</section>

<section class="section-block">
    <div class="section-header">
        <h3>Upcoming Sessions</h3>
        <a href="index.php?action=bookings" class="btn-secondary">View All</a>
    </div>
    <?php if (!$bookings): ?>
        <p class="empty-state">You have no upcoming session. <a href="index.php?action=tutors">Find a tutor</a></p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Tutor</th><th>Subject</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['tutor_name']) ?></td>
                            <td><?= htmlspecialchars($booking['subject']) ?></td>
                            <td><?= htmlspecialchars(showDate($booking['session_date'])) ?></td>
                            <td><?= htmlspecialchars(showTime($booking)) ?></td>
                            <td><?= badge($booking['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
