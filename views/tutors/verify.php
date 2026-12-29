<?php
$pageTitle = 'Verify Tutors';
$pageNote = 'Check new tutors of ' . $_SESSION['user']['division'] . ' division';
$menu = 'verify_tutors';
$messages = [
    'verified' => 'The tutor was verified and can log in now.',
    'rejected' => 'The tutor was rejected.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Tutors</h3><span class="badge"><?= count($tutors) ?></span></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Name</th><th>Contact</th><th>Qualification</th><th>Area</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($tutors as $tutor): ?>
                    <tr>
                        <td><?= htmlspecialchars($tutor['full_name']) ?></td>
                        <td><?= htmlspecialchars($tutor['email']) ?><br><small><?= htmlspecialchars($tutor['phone']) ?></small></td>
                        <td><?= htmlspecialchars($tutor['grade']) ?><br><small><?= htmlspecialchars($tutor['detailed_grade']) ?></small></td>
                        <td><?= htmlspecialchars($tutor['area']) ?></td>
                        <td><?= badge($tutor['status']) ?></td>
                        <td>
                            <?php if ($tutor['status'] === 'Pending Verification'): ?>
                                <div class="table-actions">
                                    <form method="POST" action="index.php?action=tutor_verify">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $tutor['id'] ?>">
                                        <input type="hidden" name="status" value="Active">
                                        <button type="submit" class="btn-success">Verify</button>
                                    </form>
                                    <form method="POST" action="index.php?action=tutor_verify" onsubmit="return confirm('Reject this tutor?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $tutor['id'] ?>">
                                        <input type="hidden" name="status" value="Rejected">
                                        <button type="submit" class="btn-danger">Reject</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">No action needed</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
