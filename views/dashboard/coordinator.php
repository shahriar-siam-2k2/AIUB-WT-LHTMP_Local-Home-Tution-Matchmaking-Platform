<?php
$pageTitle = 'Coordinator Dashboard';
$pageNote = $division . ' division';
$menu = 'index';
require __DIR__ . '/../partials/header.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Active Tutors</p><strong><?= (int) $stats['tutors'] ?></strong></div>
    <div class="stat-card"><p>Active Students</p><strong><?= (int) $stats['students'] ?></strong></div>
    <div class="stat-card"><p>Tutors to Verify</p><strong><?= (int) $stats['pending'] ?></strong></div>
    <div class="stat-card"><p>Suspended Accounts</p><strong><?= (int) $stats['suspended'] ?></strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Quick Actions</h3></div>
    <div class="quick-actions-grid">
        <a href="index.php?action=verify_tutors">📜 Verify Tutors</a>
        <a href="index.php?action=approve_subjects">✅ Approve Subjects</a>
        <a href="index.php?action=disputes">⚖️ Disputes</a>
        <a href="index.php?action=suspensions">🚫 Suspend Accounts</a>
        <a href="index.php?action=area_reports">📈 Area Reports</a>
        <a href="index.php?action=alerts">📢 Broadcast Alert</a>
    </div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Tutors Waiting for Verification</h3><span class="badge"><?= (int) $stats['pending'] ?></span></div>
    <?php if ((int) $stats['pending'] === 0): ?>
        <p class="empty-state">Every tutor is verified.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Qualification</th><th>Area</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($tutors as $tutor): ?>
                        <?php if ($tutor['status'] === 'Pending Verification'): ?>
                            <tr>
                                <td><?= htmlspecialchars($tutor['full_name']) ?></td>
                                <td><?= htmlspecialchars($tutor['detailed_grade']) ?></td>
                                <td><?= htmlspecialchars($tutor['area']) ?></td>
                                <td><a href="index.php?action=verify_tutors" class="btn-primary">Verify</a></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>Open Disputes</h3><span class="badge"><?= count($disputes) ?></span></div>
    <?php if (!$disputes): ?>
        <p class="empty-state">There is no open dispute.</p>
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
