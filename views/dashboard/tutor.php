<?php
$pageTitle = 'Tutor Dashboard';
$pageNote = 'Welcome, ' . $_SESSION['user']['full_name'];
$menu = 'index';
require __DIR__ . '/../partials/header.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Pending Requests</p><strong><?= (int) $stats['pending'] ?></strong></div>
    <div class="stat-card"><p>Confirmed Sessions</p><strong><?= (int) $stats['confirmed'] ?></strong></div>
    <div class="stat-card"><p>Completed Sessions</p><strong><?= (int) $stats['completed'] ?></strong></div>
    <div class="stat-card"><p>Net Earnings</p><strong>৳<?= (int) $stats['earned'] ?></strong></div>
    <div class="stat-card"><p>Average Rating</p><strong><?= htmlspecialchars($rating['rating']) ?> / 5</strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Quick Actions</h3></div>
    <div class="quick-actions-grid">
        <a href="index.php?action=subject_create">📖 Add Subject</a>
        <a href="index.php?action=slots">📅 Set Availability</a>
        <a href="index.php?action=progress_create">📈 Log Progress</a>
        <a href="index.php?action=material_create">📚 Upload Material</a>
        <a href="index.php?action=reviews">⭐ Student Reviews</a>
        <a href="index.php?action=earnings">💰 Request Payout</a>
    </div>
</section>

<section class="section-block">
    <div class="section-header">
        <h3>New Booking Requests</h3>
        <a href="index.php?action=booking_requests" class="btn-secondary">View All</a>
    </div>
    <?php if (!$bookings): ?>
        <p class="empty-state">No request is waiting for you.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Student</th><th>Subject</th><th>Date</th><th>Time</th><th>Mode</th></tr></thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['student_name']) ?></td>
                            <td><?= htmlspecialchars($booking['subject']) ?></td>
                            <td><?= htmlspecialchars(showDate($booking['session_date'])) ?></td>
                            <td><?= htmlspecialchars(showTime($booking)) ?></td>
                            <td><?= htmlspecialchars($booking['mode']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
