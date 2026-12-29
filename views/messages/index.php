<?php
$pageTitle = 'Messages';
$pageNote = $_SESSION['user']['role'] === 'Student' ? 'Talk to your tutors' : 'Talk to your students';
$menu = 'messages';
$scripts = $contact ? ['messages.js'] : [];
require __DIR__ . '/../partials/header.php';
?>
<section class="section-block">
    <?php if (!$contact): ?>
        <p class="empty-state">You can send messages after your first booking.</p>
    <?php else: ?>
        <div class="chat-layout">
            <div class="chat-contacts">
                <?php foreach ($contacts as $person): ?>
                    <a href="index.php?action=messages&user_id=<?= (int) $person['id'] ?>" class="<?= $person['id'] === $contact['id'] ? 'active' : '' ?>">
                        <img src="<?= htmlspecialchars(pictureUrl($person['picture'])) ?>" alt="" class="header-user-img">
                        <span><?= htmlspecialchars($person['full_name']) ?><br><small><?= htmlspecialchars($person['role'] . ', ' . $person['area']) ?></small></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="chat-box">
                <h3><?= htmlspecialchars($contact['full_name']) ?></h3>
                <div class="chat-messages">
                    <div class="chat-list" id="chat"></div>
                </div>
                <small class="field-error" id="chatError"></small>
                <div class="chat-form">
                    <input type="hidden" id="csrf" value="<?= htmlspecialchars($_SESSION['csrf']) ?>">
                    <input type="hidden" id="contact_id" value="<?= (int) $contact['id'] ?>">
                    <input type="text" id="body" placeholder="Write a message" maxlength="1000">
                    <button type="button" class="btn-primary" id="send">Send</button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
