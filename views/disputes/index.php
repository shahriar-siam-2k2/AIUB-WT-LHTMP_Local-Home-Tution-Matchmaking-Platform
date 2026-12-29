<?php
$isCoordinator = $_SESSION['user']['role'] === 'Area Coordinator';
$pageTitle = $isCoordinator ? 'Dispute Resolution' : 'Dispute Center';
$pageNote = $isCoordinator ? 'Disputes of ' . $_SESSION['user']['division'] . ' division' : 'Disputes of every division';
$menu = 'disputes';
$messages = [
    'created' => 'The dispute was added.',
    'updated' => 'The dispute status was updated.',
    'resolved' => 'The dispute was resolved.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header">
        <h3>Disputes</h3>
        <a href="index.php?action=dispute_create" class="btn-primary">+ Add Dispute</a>
    </div>
    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="action" value="disputes">
        <select name="status">
            <option value="">All Statuses</option>
            <?= options(Dispute::STATUSES, $status) ?>
        </select>
        <select name="priority">
            <option value="">All Priorities</option>
            <?= options(Dispute::PRIORITIES, $priority) ?>
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <span class="badge"><?= count($disputes) ?></span>
    </form>
    <?php if (!$disputes): ?>
        <p class="empty-state">No dispute was found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Parties</th><th>Category</th><th>Description</th><th>Date</th><th>Priority</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($disputes as $dispute): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($dispute['complainant_name']) ?><br>
                                <small>against <?= htmlspecialchars($dispute['respondent_name']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($dispute['category']) ?></td>
                            <td><?= htmlspecialchars($dispute['description']) ?></td>
                            <td><?= htmlspecialchars(showDate($dispute['incident_date'])) ?></td>
                            <td><?= badge($dispute['priority']) ?></td>
                            <td><?= badge($dispute['status']) ?></td>
                            <td>
                                <?php if ($dispute['status'] === 'Resolved'): ?>
                                    <strong><?= htmlspecialchars($dispute['verdict']) ?></strong><br>
                                    <small><?= htmlspecialchars($dispute['ruling_notes']) ?></small>
                                <?php else: ?>
                                    <div class="table-actions">
                                        <?php if ($isCoordinator): ?>
                                            <form method="POST" action="index.php?action=dispute_status" class="table-actions">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="id" value="<?= (int) $dispute['id'] ?>">
                                                <button type="submit" name="status" value="Under Review" class="btn-secondary">Review</button>
                                                <button type="submit" name="status" value="Escalated" class="btn-danger">Escalate</button>
                                            </form>
                                        <?php endif; ?>
                                        <a href="index.php?action=dispute_resolve&id=<?= (int) $dispute['id'] ?>" class="btn-success">Resolve</a>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
