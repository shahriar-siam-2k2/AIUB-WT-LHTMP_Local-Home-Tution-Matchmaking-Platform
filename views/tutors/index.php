<?php
$pageTitle = 'Find Tutors';
$pageNote = 'Search verified tutors by name, subject or area';
$menu = 'tutors';
$scripts = ['tutors.js'];
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block">
    <div class="filter-bar">
        <input type="text" id="q" placeholder="Search tutor, subject or area">
        <select id="subject">
            <option value="">All Subjects</option>
            <?= options(Subject::FILTERS, '') ?>
        </select>
        <select id="rate">
            <option value="">Any Fee</option>
            <option value="low">Below ৳2500</option>
            <option value="mid">৳2500 - ৳3500</option>
            <option value="high">Above ৳3500</option>
        </select>
        <span class="badge" id="count"></span>
    </div>
    <div class="tutor-cards-grid" id="tutors"></div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
