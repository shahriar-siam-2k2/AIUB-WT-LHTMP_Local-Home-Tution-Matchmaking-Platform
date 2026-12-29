<?php
$pageTitle = 'Broadcast Alerts';
$pageNote = $user['role'] === 'Admin' ? 'Send a notification to every division' : 'Send a notification to ' . $user['division'] . ' division';
$menu = 'alerts';
$messages = [
    'created' => 'The alert was sent.',
    'revoked' => 'The alert was revoked.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header"><h3>New Alert</h3></div>
    <form method="POST" action="index.php?action=alerts" class="form-body" novalidate>
        <?= csrfField() ?>
        <div class="form-group">
            <label for="title">Title <span class="req">*</span></label>
            <input type="text" id="title" name="title" value="<?= htmlspecialchars($old['title']) ?>">
            <?php if (isset($errors['title'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['title']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-row three">
            <div class="form-group">
                <label for="category">Category <span class="req">*</span></label>
                <select id="category" name="category">
                    <option value="">Select Category</option>
                    <?= options(Alert::CATEGORIES, $old['category']) ?>
                </select>
                <?php if (isset($errors['category'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['category']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="priority">Priority <span class="req">*</span></label>
                <select id="priority" name="priority">
                    <option value="">Select Priority</option>
                    <?= options(Alert::PRIORITIES, $old['priority']) ?>
                </select>
                <?php if (isset($errors['priority'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['priority']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="audience">Audience <span class="req">*</span></label>
                <select id="audience" name="audience">
                    <option value="">Select Audience</option>
                    <?= options(Alert::AUDIENCES, $old['audience']) ?>
                </select>
                <?php if (isset($errors['audience'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['audience']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="message">Message <span class="req">*</span></label>
            <textarea id="message" name="message" rows="4"><?= htmlspecialchars($old['message']) ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['message']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Send Alert</button>
        </div>
    </form>
</section>

<section class="section-block">
    <div class="section-header"><h3>Sent Alerts</h3><span class="badge"><?= count($alerts) ?></span></div>
    <?php if (!$alerts): ?>
        <p class="empty-state">No alert has been sent yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Title</th><th>Category</th><th>Audience</th><th>Division</th><th>Priority</th><th>Sent By</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($alerts as $alert): ?>
                        <tr>
                            <td><?= htmlspecialchars($alert['title']) ?><br><small><?= htmlspecialchars($alert['message']) ?></small></td>
                            <td><?= htmlspecialchars($alert['category']) ?></td>
                            <td><?= htmlspecialchars($alert['audience']) ?></td>
                            <td><?= htmlspecialchars($alert['division'] === '' ? 'All' : $alert['division']) ?></td>
                            <td><?= badge($alert['priority']) ?></td>
                            <td><?= htmlspecialchars($alert['full_name']) ?><br><small><?= htmlspecialchars(showDate($alert['created_at'])) ?></small></td>
                            <td><?= badge($alert['status']) ?></td>
                            <td>
                                <?php if ($alert['status'] === 'Active'): ?>
                                    <form method="POST" action="index.php?action=alert_revoke" onsubmit="return confirm('Revoke this alert?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $alert['id'] ?>">
                                        <button type="submit" class="btn-danger">Revoke</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-muted">Closed</span>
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
