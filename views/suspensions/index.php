<?php
$pageTitle = 'Suspend Accounts';
$pageNote = 'Suspend or reinstate users of ' . $division . ' division';
$menu = 'suspensions';
$messages = [
    'suspended' => 'The account was suspended.',
    'reinstated' => 'The account was reinstated.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Suspend an Account</h3></div>
    <form method="POST" action="index.php?action=suspensions" class="form-body" onsubmit="return confirm('Suspend this account?');" novalidate>
        <?= csrfField() ?>
        <div class="form-row">
            <div class="form-group">
                <label for="user_id">User <span class="req">*</span></label>
                <select id="user_id" name="user_id">
                    <option value="">Select User</option>
                    <?php foreach ($people as $person): ?>
                        <?php if ($person['status'] === 'Active'): ?>
                            <option value="<?= (int) $person['id'] ?>" <?= (string) $person['id'] === $old['user_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($person['full_name'] . ' (' . $person['role'] . ', ' . $person['area'] . ')') ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['user_id'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['user_id']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="violation">Violation <span class="req">*</span></label>
                <select id="violation" name="violation">
                    <option value="">Select Violation</option>
                    <?= options(Suspension::VIOLATIONS, $old['violation']) ?>
                </select>
                <?php if (isset($errors['violation'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['violation']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="description">Description <span class="req">*</span></label>
            <textarea id="description" name="description" rows="4"><?= htmlspecialchars($old['description']) ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['description']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-danger">Suspend Account</button>
        </div>
    </form>
</section>

<section class="section-block">
    <div class="section-header"><h3>Suspended Accounts</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Role</th><th>Area</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <?php foreach ($people as $person): ?>
                    <?php if ($person['status'] === 'Suspended'): ?>
                        <tr>
                            <td><?= htmlspecialchars($person['full_name']) ?></td>
                            <td><?= htmlspecialchars($person['role']) ?></td>
                            <td><?= htmlspecialchars($person['area']) ?></td>
                            <td><?= badge($person['status']) ?></td>
                            <td>
                                <form method="POST" action="index.php?action=user_reinstate">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int) $person['id'] ?>">
                                    <button type="submit" class="btn-success">Reinstate</button>
                                </form>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Suspension History</h3></div>
    <?php if (!$history): ?>
        <p class="empty-state">No account has been suspended yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Name</th><th>Role</th><th>Violation</th><th>Description</th><th>Suspended</th><th>Reinstated</th></tr></thead>
                <tbody>
                    <?php foreach ($history as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['full_name']) ?></td>
                            <td><?= htmlspecialchars($row['role']) ?></td>
                            <td><?= htmlspecialchars($row['violation']) ?></td>
                            <td><?= htmlspecialchars($row['description']) ?></td>
                            <td><?= htmlspecialchars(showDate($row['created_at'])) ?></td>
                            <td><?= $row['reinstated_at'] ? htmlspecialchars(showDate($row['reinstated_at'])) : 'Not yet' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
