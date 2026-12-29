<?php
$pageTitle = 'Payment Gateway';
$pageNote = 'Verify student payments and tutor payouts';
$menu = 'payments';
$messages = [
    'completed' => 'The payment was verified.',
    'refunded' => 'The payment was refunded.',
    'disbursed' => 'The payout was disbursed.',
    'rejected' => 'The payout was rejected.',
];
$problems = ['status' => 'The status of this payment cannot be changed that way.'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Completed Payments</p><strong>৳<?= (int) $completed['amount'] ?></strong></div>
    <div class="stat-card"><p>Platform Commission</p><strong>৳<?= (int) $completed['commission'] ?></strong></div>
    <div class="stat-card"><p>Pending Payments</p><strong>৳<?= (int) $pending['amount'] ?></strong></div>
    <div class="stat-card"><p>Refunded</p><strong>৳<?= (int) $refunded['amount'] ?></strong></div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Received by Method</h3></div>
    <div class="gateway-row">
        <?php foreach ($gateways as $name => $amount): ?>
            <div class="gateway-item">
                <img src="assets/img/<?= strtolower($name) ?>.png" alt="<?= htmlspecialchars($name) ?>" class="method-logo">
                <strong>৳<?= (int) $amount ?></strong>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-block">
    <div class="section-header"><h3>Payments</h3><span class="badge"><?= count($payments) ?></span></div>
    <form method="GET" action="index.php" class="filter-bar">
        <input type="hidden" name="action" value="payments">
        <input type="text" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Search student or tutor">
        <select name="method">
            <option value="">All Methods</option>
            <?= options(Payment::METHODS, $method) ?>
        </select>
        <select name="status">
            <option value="">All Statuses</option>
            <?= options(Payment::STATUSES, $status) ?>
        </select>
        <button type="submit" class="btn-primary">Search</button>
    </form>
    <?php if (!$payments): ?>
        <p class="empty-state">No payment was found.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>ID</th><th>Student</th><th>Tutor</th><th>Subject</th><th>Amount</th><th>Commission</th><th>Method</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td>PAY-<?= 1000 + $payment['id'] ?></td>
                            <td><?= htmlspecialchars($payment['student_name']) ?></td>
                            <td><?= htmlspecialchars($payment['tutor_name']) ?></td>
                            <td><?= htmlspecialchars($payment['subject']) ?></td>
                            <td>৳<?= (int) $payment['amount'] ?></td>
                            <td>৳<?= (int) $payment['commission'] ?></td>
                            <td><?= htmlspecialchars($payment['method']) ?></td>
                            <td><?= badge($payment['status']) ?></td>
                            <td>
                                <?php if ($payment['status'] === 'Pending'): ?>
                                    <form method="POST" action="index.php?action=payment_status">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $payment['id'] ?>">
                                        <input type="hidden" name="status" value="Completed">
                                        <button type="submit" class="btn-success">Verify</button>
                                    </form>
                                <?php elseif ($payment['status'] === 'Completed'): ?>
                                    <form method="POST" action="index.php?action=payment_status" onsubmit="return confirm('Refund this payment?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $payment['id'] ?>">
                                        <input type="hidden" name="status" value="Refunded">
                                        <button type="submit" class="btn-danger">Refund</button>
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

<section class="section-block">
    <div class="section-header">
        <h3>Tutor Payouts</h3>
        <form method="POST" action="index.php?action=payouts_disburse" onsubmit="return confirm('Disburse every pending payout?');">
            <?= csrfField() ?>
            <button type="submit" class="btn-primary">Disburse All Pending</button>
        </form>
    </div>
    <?php if (!$payouts): ?>
        <p class="empty-state">No tutor has requested a payout.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Tutor</th><th>Amount</th><th>Method</th><th>Account</th><th>Note</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($payouts as $payout): ?>
                        <tr>
                            <td><?= htmlspecialchars($payout['full_name']) ?></td>
                            <td>৳<?= (int) $payout['amount'] ?></td>
                            <td><?= htmlspecialchars($payout['method']) ?></td>
                            <td><?= htmlspecialchars($payout['account_number']) ?><br><small><?= htmlspecialchars($payout['account_name']) ?></small></td>
                            <td><?= htmlspecialchars($payout['note']) ?></td>
                            <td><?= badge($payout['status']) ?></td>
                            <td>
                                <?php if ($payout['status'] === 'Pending'): ?>
                                    <form method="POST" action="index.php?action=payout_status" class="table-actions">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $payout['id'] ?>">
                                        <button type="submit" name="status" value="Disbursed" class="btn-success">Disburse</button>
                                        <button type="submit" name="status" value="Rejected" class="btn-danger">Reject</button>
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
