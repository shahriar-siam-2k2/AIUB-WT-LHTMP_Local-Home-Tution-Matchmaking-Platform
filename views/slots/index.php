<?php
$pageTitle = 'Availability';
$pageNote = 'Set the hours when students can book you';
$menu = 'slots';
$messages = [
    'created' => 'Time slots were created. Slots that overlap an old slot were skipped.',
    'updated' => 'Time slot was updated.',
    'deleted' => 'Time slot was deleted.',
];
$problems = ['booked' => 'This time slot has bookings. Disable it instead of deleting it.'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block">
    <div class="section-header"><h3>Add Time Slots</h3></div>
    <form method="POST" action="index.php?action=slots" class="form-body" novalidate>
        <?= csrfField() ?>
        <div class="form-group">
            <label>Days <span class="req">*</span></label>
            <div class="radio-group">
                <?php foreach (Slot::DAYS as $day): ?>
                    <label class="check-label">
                        <input type="checkbox" name="days[]" value="<?= $day ?>" <?= in_array($day, $old['days']) ? 'checked' : '' ?>> <?= $day ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['days'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['days']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="start_time">Start Time <span class="req">*</span></label>
                <input type="time" id="start_time" name="start_time" value="<?= htmlspecialchars($old['start_time']) ?>">
                <?php if (isset($errors['start_time'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['start_time']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="end_time">End Time <span class="req">*</span></label>
                <input type="time" id="end_time" name="end_time" value="<?= htmlspecialchars($old['end_time']) ?>">
                <?php if (isset($errors['end_time'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['end_time']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="duration">Session Duration (minutes)</label>
                <select id="duration" name="duration"><?= options(Slot::DURATIONS, $old['duration']) ?></select>
                <?php if (isset($errors['duration'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['duration']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="buffer">Break Between Sessions (minutes)</label>
                <select id="buffer" name="buffer"><?= options(Slot::BUFFERS, $old['buffer']) ?></select>
                <?php if (isset($errors['buffer'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['buffer']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Create Slots</button>
        </div>
    </form>
</section>

<section class="section-block">
    <div class="section-header"><h3>My Time Slots</h3><span class="badge"><?= count($slots) ?></span></div>
    <?php if (!$slots): ?>
        <p class="empty-state">You have no time slot yet.</p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Day</th><th>Time</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php foreach (Slot::DAYS as $day): ?>
                        <?php foreach ($slots as $slot): ?>
                            <?php if ($slot['day'] === $day): ?>
                                <tr>
                                    <td><?= htmlspecialchars($slot['day']) ?></td>
                                    <td><?= htmlspecialchars(showTime($slot)) ?></td>
                                    <td><?= badge($slot['status']) ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <form method="POST" action="index.php?action=slot_toggle">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="id" value="<?= (int) $slot['id'] ?>">
                                                <button type="submit" class="btn-secondary"><?= $slot['status'] === 'Available' ? 'Disable' : 'Enable' ?></button>
                                            </form>
                                            <form method="POST" action="index.php?action=slot_delete" onsubmit="return confirm('Delete this time slot?');">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="id" value="<?= (int) $slot['id'] ?>">
                                                <button type="submit" class="btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-header"><h3>This Week</h3></div>
    <?php require __DIR__ . '/../partials/week.php'; ?>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
