<?php
$pageTitle = 'My Schedule';
$pageNote = 'Confirmed sessions of this week';
$menu = 'schedule';
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block">
    <div class="section-header"><h3>This Week</h3></div>
    <?php require __DIR__ . '/../partials/week.php'; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
