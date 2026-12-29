<?php
$pageTitle = 'Study Materials';
$pageNote = 'Notes, worksheets and past papers from the tutors';
$menu = 'materials';
$scripts = ['materials.js'];
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block">
    <div class="filter-bar">
        <input type="text" id="q" placeholder="Search title or tutor">
        <select id="subject">
            <option value="">All Subjects</option>
            <?= options(Material::SUBJECTS, '') ?>
        </select>
        <span class="badge" id="count"></span>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Title</th><th>Subject</th><th>Grade</th><th>Type</th><th>Tutor</th><th>Size</th><th>Action</th></tr></thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
