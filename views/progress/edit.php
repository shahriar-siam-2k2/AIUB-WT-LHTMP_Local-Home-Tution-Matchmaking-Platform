<?php
$pageTitle = 'Edit Progress';
$pageNote = $log['student_name'] . ' - ' . $log['subject'] . ', ' . showDate($log['session_date']);
$menu = 'progress';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=progress_edit&id=<?= (int) $log['id'] ?>" novalidate>
        <?= csrfField() ?>
        <?php require __DIR__ . '/form-fields.php'; ?>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Progress</button>
            <a href="index.php?action=progress" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
