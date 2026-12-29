<?php
$pageTitle = 'Study Materials';
$pageNote = 'Files you share with students';
$menu = 'materials';
$messages = [
    'created' => 'Study material was uploaded.',
    'deleted' => 'Study material was deleted.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header">
        <h3>My Uploads</h3>
        <a href="index.php?action=material_create" class="btn-primary">+ Upload Material</a>
    </div>
    <?php if (!$materials): ?>
        <p class="empty-state">You have not uploaded any file yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Title</th><th>Subject</th><th>Grade</th><th>Type</th><th>Size</th><th>Downloads</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach ($materials as $material): ?>
                        <tr>
                            <td><?= htmlspecialchars($material['title']) ?><br><small><?= htmlspecialchars($material['notes']) ?></small></td>
                            <td><?= htmlspecialchars($material['subject']) ?></td>
                            <td><?= htmlspecialchars($material['grade']) ?></td>
                            <td><?= htmlspecialchars($material['type']) ?></td>
                            <td><?= round($material['file_size'] / 1024, 1) ?> KB</td>
                            <td><?= (int) $material['downloads'] ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="index.php?action=material_download&id=<?= (int) $material['id'] ?>" class="btn-secondary">Open</a>
                                    <form method="POST" action="index.php?action=material_delete" onsubmit="return confirm('Delete this study material?');">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="id" value="<?= (int) $material['id'] ?>">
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
