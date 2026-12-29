<?php
$pageTitle = 'Booking Requests';
$pageNote = 'Confirm, decline and complete sessions';
$menu = 'booking_requests';
$messages = [
    'confirmed' => 'The booking was confirmed.',
    'declined' => 'The booking was declined.',
    'completed' => 'The session was marked as completed.',
];
$problems = [
    'taken' => 'Another student already has this time slot on that date.',
    'status' => 'The status of this booking cannot be changed that way.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="stats-grid">
    <?php foreach ($stats as $name => $total): ?>
        <div class="stat-card"><p><?= htmlspecialchars($name) ?></p><strong><?= (int) $total ?></strong></div>
    <?php endforeach; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>Requests</h3><span class="badge"><?= count($bookings) ?></span></div>
    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="action" value="booking_requests">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search student or subject">
        <select name="status">
            <option value="">All Statuses</option>
            <?= options(Booking::STATUSES, $status) ?>
        </select>
        <button type="submit" class="btn-primary">Search</button>
    </form>
    <?php if (!$bookings): ?>
        <p class="empty-state">No booking was found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Student</th><th>Subject</th><th>Date and Time</th><th>Mode</th><th>Note</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['student_name']) ?><br><small><?= htmlspecialchars($booking['student_area']) ?></small></td>
                            <td><?= htmlspecialchars($booking['subject']) ?></td>
                            <td><?= htmlspecialchars(showDate($booking['session_date'])) ?><br><small><?= htmlspecialchars(showTime($booking)) ?></small></td>
                            <td><?= htmlspecialchars($booking['mode']) ?></td>
                            <td><?= htmlspecialchars($booking['note']) ?></td>
                            <td><?= badge($booking['status']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <?php if ($booking['status'] === 'Pending'): ?>
                                        <form method="POST" action="index.php?action=booking_status">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                            <input type="hidden" name="status" value="Confirmed">
                                            <button type="submit" class="btn-success">Confirm</button>
                                        </form>
                                        <form method="POST" action="index.php?action=booking_status" onsubmit="return confirm('Decline this request?');">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                            <input type="hidden" name="status" value="Declined">
                                            <button type="submit" class="btn-danger">Decline</button>
                                        </form>
                                    <?php elseif ($booking['status'] === 'Confirmed' && $booking['session_date'] <= date('Y-m-d')): ?>
                                        <form method="POST" action="index.php?action=booking_status">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="id" value="<?= (int) $booking['id'] ?>">
                                            <input type="hidden" name="status" value="Completed">
                                            <button type="submit" class="btn-success">Mark Completed</button>
                                        </form>
                                    <?php endif; ?>
                                    <a href="index.php?action=messages&user_id=<?= (int) $booking['student_id'] ?>" class="btn-secondary">Message</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
