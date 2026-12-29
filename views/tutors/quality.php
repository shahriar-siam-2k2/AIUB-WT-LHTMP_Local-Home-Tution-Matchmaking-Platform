<?php
$pageTitle = 'Tutor Quality';
$pageNote = 'Ratings and finished sessions of ' . $_SESSION['user']['division'] . ' division';
$menu = 'tutor_quality';
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Tutor Performance</h3></div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Tutor</th><th>Area</th><th>Rating</th><th>Reviews</th><th>Bookings</th><th>Completed</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($tutors as $tutor): ?>
                    <tr>
                        <td><?= htmlspecialchars($tutor['full_name']) ?></td>
                        <td><?= htmlspecialchars($tutor['area']) ?></td>
                        <td><?= $tutor['reviews'] > 0 ? htmlspecialchars($tutor['rating']) . ' / 5' : 'No rating' ?></td>
                        <td><?= (int) $tutor['reviews'] ?></td>
                        <td><?= (int) $tutor['bookings'] ?></td>
                        <td><?= (int) $tutor['completed'] ?></td>
                        <td><?= badge($tutor['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
