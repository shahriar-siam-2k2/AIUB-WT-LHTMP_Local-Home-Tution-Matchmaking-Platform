<!-- Weekly calendar. $week holds the sessions of every date. -->
<div class="schedule-grid-container">
    <?php foreach ($week as $date => $sessions): ?>
        <div class="schedule-day-column">
            <div class="schedule-day-header">
                <?= date('l', strtotime($date)) ?><br>
                <small><?= htmlspecialchars(showDate($date)) ?></small>
            </div>
            <?php foreach ($sessions as $session): ?>
                <div class="schedule-slot-card">
                    <div class="schedule-slot-time"><?= htmlspecialchars(showTime($session)) ?></div>
                    <div><?= htmlspecialchars($session['subject']) ?></div>
                    <small>
                        <?= htmlspecialchars($_SESSION['user']['role'] === 'Tutor' ? $session['student_name'] : $session['tutor_name']) ?>
                        (<?= htmlspecialchars($session['mode']) ?>)
                    </small>
                    <?= badge($session['status']) ?>
                </div>
            <?php endforeach; ?>
            <?php if (!$sessions): ?>
                <p class="schedule-day-off">No session</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
