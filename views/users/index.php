<?php
$pageTitle = 'User Management';
$pageNote = 'Search, add, edit and suspend accounts';
$menu = 'users';
$messages = [
    'created' => 'User was added.',
    'updated' => 'User was updated.',
];
$scripts = ['users.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header">
        <h3>All Users</h3>
        <a href="index.php?action=user_create" class="btn-primary">+ Add User</a>
    </div>
    <div class="filter-bar">
        <input type="text" id="q" placeholder="Search name, email or phone">
        <select id="role">
            <option value="">All Roles</option>
            <?= options(User::ROLES, '') ?>
        </select>
        <select id="status">
            <option value="">All Statuses</option>
            <?= options(User::STATUSES, '') ?>
        </select>
        <span class="badge" id="count"></span>
    </div>
    <p class="alert error hidden" id="userError"></p>
    <input type="hidden" id="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
    <input type="hidden" id="myId" value="<?= (int) $_SESSION['user']['id'] ?>">
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Role</th><th>Contact</th><th>Location</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
