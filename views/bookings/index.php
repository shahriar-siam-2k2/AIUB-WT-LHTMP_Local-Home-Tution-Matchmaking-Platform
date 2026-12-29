<?php
$pageTitle = 'My Sessions';
$pageNote = 'Upcoming and past tuition sessions';
$menu = 'bookings';
$messages = [
    'created' => 'Your booking request was sent to the tutor.',
    'updated' => 'Your session was rescheduled. The tutor has to confirm it again.',
    'cancelled' => 'Your session was cancelled.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header">
        <h3>Upcoming Sessions</h3>
        <a href="index.php?action=tutors" class="btn-primary">+ Book a Session</a>
    </div>
    <?php if (!$upcoming): ?>
        <p class="empty-state">You have no upcoming session.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Tutor</th><th>Subject</th><th>Date</th><th>Time</th><th>Mode</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($upcoming as $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['tutor_name']) ?></td>
                            <td><?= htmlspecialchars($booking['subject']) ?></td>
                            <td><?= htmlspecialchars(showDate($booking['session_date'])) ?></td>
                            <td><?= htmlspecialchars(showTime($booking)) ?></td>
                            <td><?= htmlspecialchars($booking['mode']) ?></td>
                            <td><?= badge($booking['status']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="index.php?action=messages&user_id=<?= (int) $booking['tutor_id'] ?>" class="btn-secondary">Message</a>
                                    <a href="index.php?action=booking_edit&id=<?= (int) $booking['id'] ?>" class="btn-secondary">Reschedule</a>
                                    <form method="POST" action="index.php?action=booking_cancel" onsubmit="return confirm('Cancel this session?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                        <button type="submit" class="btn-danger">Cancel</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>Past Sessions</h3></div>
    <?php if (!$past): ?>
        <p class="empty-state">You have no past session.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Tutor</th><th>Subject</th><th>Date</th><th>Fee</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($past as $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['tutor_name']) ?></td>
                            <td><?= htmlspecialchars($booking['subject']) ?></td>
                            <td><?= htmlspecialchars(showDate($booking['session_date'])) ?></td>
                            <td>৳<?= (int) $booking['fee'] ?></td>
                            <td><?= badge($booking['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>My Progress</h3></div>
    <?php if (!$logs): ?>
        <p class="empty-state">Your tutor has not logged any progress yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Date</th><th>Subject</th><th>Attendance</th><th>Test Score</th><th>Syllabus</th><th>Tutor Remarks</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= htmlspecialchars(showDate($log['session_date'])) ?></td>
                            <td><?= htmlspecialchars($log['subject']) ?></td>
                            <td><?= badge($log['attendance']) ?></td>
                            <td><?= (int) $log['score'] ?>%</td>
                            <td><?= (int) $log['syllabus'] ?>%</td>
                            <td><?= htmlspecialchars($log['notes']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
