<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$pageNote = $pageNote ?? '';
$menu = $menu ?? '';
$account = $_SESSION['user'];

switch ($account['role']) {
    case 'Admin':
        $links = [
            'index' => ['📊', 'Dashboard'],
            'profile' => ['👤', 'Profile'],
            'users' => ['👥', 'User Management'],
            'payments' => ['💳', 'Payment Gateway'],
            'disputes' => ['⚖️', 'Dispute Center'],
            'moderation' => ['🛡️', 'Content Moderation'],
            'alerts' => ['📢', 'Broadcast Alerts'],
            'analytics' => ['📈', 'Global Analytics'],
        ];
        break;
    case 'Area Coordinator':
        $links = [
            'index' => ['📊', 'Dashboard'],
            'profile' => ['👤', 'Profile'],
            'verify_tutors' => ['📜', 'Verify Tutors'],
            'approve_subjects' => ['✅', 'Approve Subjects'],
            'disputes' => ['⚖️', 'Dispute Resolution'],
            'tutor_quality' => ['⭐', 'Tutor Quality'],
            'suspensions' => ['🚫', 'Suspend Accounts'],
            'area_reports' => ['📈', 'Area Reports'],
            'alerts' => ['📢', 'Broadcast Alert'],
        ];
        break;
    case 'Tutor':
        $links = [
            'index' => ['📊', 'Dashboard'],
            'profile' => ['👤', 'My Profile'],
            'subjects' => ['📖', 'My Subjects'],
            'slots' => ['📅', 'Availability'],
            'booking_requests' => ['📨', 'Booking Requests'],
            'progress' => ['📈', 'Student Progress'],
            'materials' => ['📚', 'Study Materials'],
            'messages' => ['💬', 'Messages'],
            'reviews' => ['⭐', 'Reviews'],
            'earnings' => ['💰', 'Earnings'],
        ];
        break;
    default:
        $links = [
            'index' => ['🖥️', 'Dashboard'],
            'tutors' => ['🔍', 'Find Tutors'],
            'bookings' => ['🕓', 'My Sessions'],
            'materials' => ['📚', 'Study Materials'],
            'schedule' => ['📅', 'My Schedule'],
            'messages' => ['💬', 'Messages'],
            'reviews' => ['⭐', 'Reviews'],
            'profile' => ['👤', 'Profile'],
        ];
        break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LHTMP - <?= htmlspecialchars($pageTitle) ?></title>
    <link rel="icon" href="assets/img/logo.svg">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="assets/img/logo.svg" alt="LHTMP Logo">
        <h2><?= htmlspecialchars($account['role']) ?></h2>
        <p>LHTMP Portal</p>
    </div>
    <nav class="sidebar-nav">
        <?php foreach ($links as $link => $item): ?>
            <a href="index.php?action=<?= $link ?>" class="<?= $menu === $link ? 'active' : '' ?>">
                <span class="nav-icon"><?= $item[0] ?></span> <?= htmlspecialchars($item[1]) ?>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-footer">
        <a href="index.php?action=logout" class="btn-logout">Logout</a>
    </div>
</aside>

<main class="main-content">
    <header class="top-header">
        <div class="header-left">
            <h1><?= htmlspecialchars($pageTitle) ?></h1>
            <p><?= htmlspecialchars($pageNote) ?></p>
        </div>
        <div class="header-right">
            <div class="notif-wrap">
                <button type="button" class="notif-btn" id="bell" title="Notifications">🔔
                    <span class="notif-badge" id="bellCount">0</span>
                </button>
                <div class="notif-panel hidden" id="bellPanel"></div>
            </div>
            <img src="<?= htmlspecialchars(pictureUrl($account['picture'])) ?>" alt="Profile picture" class="header-user-img">
            <div class="user-info">
                <span><?= htmlspecialchars($account['full_name']) ?></span>
                <span><?= htmlspecialchars($account['area'] . ', ' . $account['division']) ?></span>
            </div>
        </div>
    </header>
