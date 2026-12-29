<?php
$pageTitle = 'Global Analytics';
$pageNote = 'Revenue and activity of every division';
$menu = 'analytics';
require __DIR__ . '/../partials/header.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Total Users</p><strong><?= (int) $stats['users'] ?></strong></div>
    <div class="stat-card"><p>Total Bookings</p><strong><?= (int) $stats['bookings'] ?></strong></div>
    <div class="stat-card"><p>Completed Sessions</p><strong><?= (int) $stats['completed'] ?></strong></div>
    <div class="stat-card"><p>Platform Commission</p><strong>৳<?= (int) $stats['commission'] ?></strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Monthly Revenue</h3></div>
    <?php if (!$months): ?>
        <p class="empty-state">No payment has been completed yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Month</th><th>Payments</th><th>Amount</th><th>Commission</th></tr></thead>
                <tbody>
                    <?php foreach ($months as $month => $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($month) ?></td>
                            <td><?= (int) $row['payments'] ?></td>
                            <td>৳<?= (int) $row['amount'] ?></td>
                            <td>৳<?= (int) $row['commission'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>Division Performance</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Division</th><th>Tutors</th><th>Students</th><th>Bookings</th><th>Completed</th></tr></thead>
            <tbody>
                <?php foreach ($divisions as $name => $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($name) ?></td>
                        <td><?= (int) $row['tutors'] ?></td>
                        <td><?= (int) $row['students'] ?></td>
                        <td><?= (int) $row['bookings'] ?></td>
                        <td><?= (int) $row['completed'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
