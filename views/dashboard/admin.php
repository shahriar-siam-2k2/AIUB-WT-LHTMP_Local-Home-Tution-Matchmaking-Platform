<?php
$pageTitle = 'Admin Dashboard';
$pageNote = 'Overview of the whole platform';
$menu = 'index';
require __DIR__ . '/../partials/header.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Total Users</p><strong><?= (int) $stats['users'] ?></strong></div>
    <div class="stat-card"><p>Active Tutors</p><strong><?= (int) $stats['tutors'] ?></strong></div>
    <div class="stat-card"><p>Active Students</p><strong><?= (int) $stats['students'] ?></strong></div>
    <div class="stat-card"><p>Waiting for Verification</p><strong><?= (int) $stats['pending'] ?></strong></div>
    <div class="stat-card"><p>Total Bookings</p><strong><?= (int) $stats['bookings'] ?></strong></div>
    <div class="stat-card"><p>Platform Commission</p><strong>৳<?= (int) $stats['commission'] ?></strong></div>
    <div class="stat-card"><p>Open Disputes</p><strong><?= (int) $stats['disputes'] ?></strong></div>
    <div class="stat-card"><p>Pending Reports</p><strong><?= (int) $stats['reports'] ?></strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Quick Actions</h3></div>
    <div class="quick-actions-grid">
        <a href="index.php?action=user_create">👥 Add User</a>
        <a href="index.php?action=payments">💳 Verify Payments</a>
        <a href="index.php?action=disputes">⚖️ Dispute Center</a>
        <a href="index.php?action=moderation">🛡️ Content Moderation</a>
        <a href="index.php?action=alerts">📢 Broadcast Alert</a>
        <a href="index.php?action=analytics">📈 Global Analytics</a>
    </div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Escalated Disputes</h3><span class="badge"><?= count($disputes) ?></span></div>
    <?php if (!$disputes): ?>
        <p class="empty-state">No dispute is waiting for the admin.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Complainant</th><th>Respondent</th><th>Category</th><th>Priority</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($disputes as $dispute): ?>
                        <tr>
                            <td><?= htmlspecialchars($dispute['complainant_name']) ?></td>
                            <td><?= htmlspecialchars($dispute['respondent_name']) ?></td>
                            <td><?= htmlspecialchars($dispute['category']) ?></td>
                            <td><?= badge($dispute['priority']) ?></td>
                            <td><a href="index.php?action=dispute_resolve&id=<?= (int) $dispute['id'] ?>" class="btn-primary">Resolve</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
