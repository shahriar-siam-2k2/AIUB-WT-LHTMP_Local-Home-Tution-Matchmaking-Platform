<?php
$pageTitle = 'My Profile';
$pageNote = 'Your account information';
$menu = 'profile';
$messages = ['updated' => 'Your profile was updated.'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block profile-card-layout">
    <div class="profile-summary-box">
        <img src="<?= htmlspecialchars(pictureUrl($user['picture'])) ?>" alt="Profile picture" class="avatar-large">
        <h2><?= htmlspecialchars($user['full_name']) ?></h2>
        <p class="text-muted"><?= htmlspecialchars($user['role']) ?></p>
        <?= badge($user['status']) ?>
        <a href="index.php?action=profile_edit" class="btn-primary">Edit Profile</a>
    </div>
    <div class="profile-info-grid">
        <div><span>User ID</span><strong>USR-<?= 1000 + $user['id'] ?></strong></div>
        <div><span>Email Address</span><strong><?= htmlspecialchars($user['email']) ?></strong></div>
        <div><span>Phone Number</span><strong><?= htmlspecialchars($user['phone']) ?></strong></div>
        <div><span>Date of Birth</span><strong><?= htmlspecialchars(showDate($user['dob'])) ?></strong></div>
        <div><span>Gender</span><strong><?= htmlspecialchars($user['gender']) ?></strong></div>
        <div><span>Location</span><strong><?= htmlspecialchars($user['area'] . ', ' . $user['division']) ?></strong></div>
        <?php if ($user['grade'] !== ''): ?>
            <div><span>Grade</span><strong><?= htmlspecialchars($user['grade']) ?></strong></div>
            <div><span>Detailed Grade</span><strong><?= htmlspecialchars($user['detailed_grade']) ?></strong></div>
        <?php endif; ?>
        <div><span>Member Since</span><strong><?= htmlspecialchars(showDate($user['created_at'])) ?></strong></div>
    </div>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
