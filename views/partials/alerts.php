<?php
// Only texts from the $messages and $problems lists of the page are shown
$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';
?>
<?php if (isset($messages[$success]) && empty($errors)): ?>
    <div class="alert success"><?= htmlspecialchars($messages[$success]) ?></div>
<?php endif; ?>

<?php if (isset($problems[$error]) && empty($errors)): ?>
    <div class="alert error"><?= htmlspecialchars($problems[$error]) ?></div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div class="alert error">
        <strong>Please resolve the highlighted errors below.</strong>
        <ul>
            <?php foreach ($errors as $message): ?>
                <li><?= htmlspecialchars($message) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
