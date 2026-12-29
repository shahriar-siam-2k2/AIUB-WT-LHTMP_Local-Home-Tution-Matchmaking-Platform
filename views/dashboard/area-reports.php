<?php
$pageTitle = 'Area Reports';
$pageNote = $division . ' division';
$menu = 'area_reports';
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Activity by Area</h3><span class="badge"><?= count($areas) ?> areas</span></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Area</th><th>Tutors</th><th>Students</th><th>Bookings</th><th>Completed</th></tr></thead>
            <tbody>
                <?php foreach ($areas as $name => $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($name) ?></td>
                        <td><?= (int) $row['tutors'] ?></td>
                        <td><?= (int) $row['students'] ?></td>
                        <td><?= (int) $row['bookings'] ?></td>
                        <td><?= (int) $row['completed'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
