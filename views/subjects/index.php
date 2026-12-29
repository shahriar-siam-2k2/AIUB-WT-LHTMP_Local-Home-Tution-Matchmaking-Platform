<?php
$pageTitle = 'My Subjects';
$pageNote = 'Subjects you teach and their monthly fee';
$menu = 'subjects';
$messages = [
    'created' => 'Subject was added. The area coordinator will check it.',
    'updated' => 'Subject was updated. The area coordinator will check it again.',
    'deleted' => 'Subject was deleted.',
];
$problems = ['booked' => 'This subject has bookings, so it cannot be deleted.'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header">
        <h3>Subject Offerings</h3>
        <a href="index.php?action=subject_create" class="btn-primary">+ Add Subject</a>
    </div>
    <?php if (!$subjects): ?>
        <p class="empty-state">You have not added any subject yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Subject</th><th>Class</th><th>Curriculum</th><th>Mode</th><th>Fee / Month</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <tr>
                            <td><?= htmlspecialchars($subject['name']) ?></td>
                            <td><?= htmlspecialchars($subject['level']) ?></td>
                            <td><?= htmlspecialchars($subject['curriculum']) ?></td>
                            <td><?= htmlspecialchars($subject['mode']) ?></td>
                            <td>৳<?= (int) $subject['fee'] ?></td>
                            <td><?= badge($subject['status']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="index.php?action=subject_edit&id=<?= (int) $subject['id'] ?>" class="btn-secondary">Edit</a>
                                    <form method="POST" action="index.php?action=subject_delete" onsubmit="return confirm('Delete this subject?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $subject['id'] ?>">
                                        <button type="submit" class="btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
