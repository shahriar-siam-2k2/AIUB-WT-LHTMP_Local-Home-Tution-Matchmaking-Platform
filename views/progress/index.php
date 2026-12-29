<?php
$pageTitle = 'Student Progress';
$pageNote = 'Attendance, test scores and syllabus';
$menu = 'progress';
$messages = [
    'created' => 'Progress was logged.',
    'updated' => 'Progress was updated.',
];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="stats-grid">
    <div class="stat-card"><p>Attendance</p><strong><?= (int) $averages['attendance'] ?>%</strong></div>
    <div class="stat-card"><p>Average Test Score</p><strong><?= (int) $averages['score'] ?>%</strong></div>
    <div class="stat-card"><p>Average Syllabus</p><strong><?= (int) $averages['syllabus'] ?>%</strong></div>
</section>

<section class="section-block">
    <div class="section-header">
        <h3>Progress Logs</h3>
        <a href="index.php?action=progress_create" class="btn-primary">+ Log Progress</a>
    </div>
    <?php if (!$logs): ?>
        <p class="empty-state">You have not logged any progress yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Student</th><th>Subject</th><th>Session</th><th>Attendance</th><th>Test Score</th><th>Syllabus</th><th>Remarks</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?= htmlspecialchars($log['student_name']) ?></td>
                            <td><?= htmlspecialchars($log['subject']) ?></td>
                            <td><?= htmlspecialchars(showDate($log['session_date'])) ?></td>
                            <td><?= badge($log['attendance']) ?></td>
                            <td><?= (int) $log['score'] ?>%</td>
                            <td><progress value="<?= (int) $log['syllabus'] ?>" max="100"></progress> <?= (int) $log['syllabus'] ?>%</td>
                            <td><?= htmlspecialchars($log['notes']) ?></td>
                            <td><a href="index.php?action=progress_edit&id=<?= (int) $log['id'] ?>" class="btn-secondary">Edit</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
