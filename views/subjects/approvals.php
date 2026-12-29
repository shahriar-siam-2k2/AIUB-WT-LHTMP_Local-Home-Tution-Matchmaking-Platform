<?php
$pageTitle = 'Approve Subjects';
$pageNote = 'Only approved subjects are shown to students';
$menu = 'approve_subjects';
$messages = [
    'approved' => 'The subject was approved.',
    'revision' => 'The tutor was asked to revise the subject.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Subject Offerings</h3><span class="badge"><?= count($subjects) ?></span></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Tutor</th><th>Subject</th><th>Class</th><th>Mode</th><th>Fee / Month</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($subjects as $subject): ?>
                    <tr>
                        <td><?= htmlspecialchars($subject['full_name']) ?><br><small><?= htmlspecialchars($subject['detailed_grade']) ?></small></td>
                        <td><?= htmlspecialchars($subject['name']) ?><br><small><?= htmlspecialchars($subject['description']) ?></small></td>
                        <td><?= htmlspecialchars($subject['level']) ?><br><small><?= htmlspecialchars($subject['curriculum']) ?></small></td>
                        <td><?= htmlspecialchars($subject['mode']) ?></td>
                        <td>৳<?= (int) $subject['fee'] ?></td>
                        <td><?= badge($subject['status']) ?></td>
                        <td>
                            <div class="table-actions">
                                <?php if ($subject['status'] !== 'Approved'): ?>
                                    <form method="POST" action="index.php?action=subject_approve">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $subject['id'] ?>">
                                        <input type="hidden" name="status" value="Approved">
                                        <button type="submit" class="btn-success">Approve</button>
                                    </form>
                                <?php endif; ?>
                                <?php if ($subject['status'] !== 'Revision Needed'): ?>
                                    <form method="POST" action="index.php?action=subject_approve">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $subject['id'] ?>">
                                        <input type="hidden" name="status" value="Revision Needed">
                                        <button type="submit" class="btn-secondary">Ask for Revision</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
