<?php
$pageTitle = 'Earnings';
$pageNote = 'Income after the 10% platform fee';
$menu = 'earnings';
$messages = ['requested' => 'Your payout request was sent to the admin.'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Total Income</p><strong>৳<?= (int) $completed['amount'] ?></strong></div>
    <div class="stat-card"><p>Platform Fee (10%)</p><strong>৳<?= (int) $completed['commission'] ?></strong></div>
    <div class="stat-card"><p>Available Balance</p><strong>৳<?= (int) $available ?></strong></div>
    <div class="stat-card"><p>Pending Payments</p><strong>৳<?= (int) $pending['amount'] ?></strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Request a Payout</h3></div>
    <form method="POST" action="index.php?action=earnings" class="form-body" novalidate>
        <?= csrfField() ?>
        <div class="form-row">
            <div class="form-group">
                <label for="amount">Amount (minimum 1000 tk) <span class="req">*</span></label>
                <input type="text" id="amount" name="amount" value="<?= htmlspecialchars($old['amount']) ?>">
                <?php if (isset($errors['amount'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['amount']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="method">Payout Method <span class="req">*</span></label>
                <select id="method" name="method">
                    <option value="">Select Payout Method</option>
                    <?= options(Payout::METHODS, $old['method']) ?>
                </select>
                <?php if (isset($errors['method'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['method']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="account_number">Account Number <span class="req">*</span></label>
                <input type="text" id="account_number" name="account_number" value="<?= htmlspecialchars($old['account_number']) ?>">
                <?php if (isset($errors['account_number'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['account_number']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="account_name">Account Holder Name <span class="req">*</span></label>
                <input type="text" id="account_name" name="account_name" value="<?= htmlspecialchars($old['account_name']) ?>">
                <?php if (isset($errors['account_name'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['account_name']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="note">Note</label>
            <input type="text" id="note" name="note" value="<?= htmlspecialchars($old['note']) ?>">
            <?php if (isset($errors['note'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['note']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Send Request</button>
        </div>
    </form>
</section>

<section class="section-block">
    <div class="section-header"><h3>Monthly Income</h3></div>
    <?php if (!$months): ?>
        <p class="empty-state">No payment has been completed yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Month</th><th>Payments</th><th>Income</th><th>Platform Fee</th><th>Net Income</th></tr></thead>
                <tbody>
                    <?php foreach ($months as $month => $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($month) ?></td>
                            <td><?= (int) $row['payments'] ?></td>
                            <td>৳<?= (int) $row['amount'] ?></td>
                            <td>৳<?= (int) $row['commission'] ?></td>
                            <td>৳<?= $row['amount'] - $row['commission'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>Payout History</h3></div>
    <?php if (!$payouts): ?>
        <p class="empty-state">You have not requested a payout yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Date</th><th>Amount</th><th>Method</th><th>Account</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($payouts as $payout): ?>
                        <tr>
                            <td><?= htmlspecialchars(showDate($payout['created_at'])) ?></td>
                            <td>৳<?= (int) $payout['amount'] ?></td>
                            <td><?= htmlspecialchars($payout['method']) ?></td>
                            <td><?= htmlspecialchars($payout['account_number']) ?></td>
                            <td><?= badge($payout['status']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
