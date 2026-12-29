<p class="form-summary">
    <strong><?= htmlspecialchars($subject['name']) ?></strong> (<?= htmlspecialchars($subject['level']) ?>)
    with <strong><?= htmlspecialchars($subject['full_name']) ?></strong> -
    ৳<?= (int) $subject['fee'] ?> / month, <?= htmlspecialchars($subject['mode']) ?>
</p>
<!-- booking-form.js fills the time slots for the chosen date -->
<input type="hidden" id="tutor_id" value="<?= (int) $subject['tutor_id'] ?>">
<input type="hidden" id="old_slot" value="<?= htmlspecialchars($old['slot_id']) ?>">
<div class="form-row">
    <div class="form-group">
        <label for="session_date">Session Date <span class="req">*</span></label>
        <input type="date" id="session_date" name="session_date" value="<?= htmlspecialchars($old['session_date']) ?>" min="<?= date('Y-m-d') ?>">
        <?php if (isset($errors['session_date'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['session_date']) ?></small>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="slot_id">Time Slot <span class="req">*</span></label>
        <select id="slot_id" name="slot_id">
            <option value="">Select a date first</option>
        </select>
        <?php if (isset($errors['slot_id'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['slot_id']) ?></small>
        <?php endif; ?>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="mode">Tuition Mode <span class="req">*</span></label>
        <select id="mode" name="mode">
            <option value="">Select Tuition Mode</option>
            <?= options(Booking::MODES, $old['mode']) ?>
        </select>
        <?php if (isset($errors['mode'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['mode']) ?></small>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label>Payment Method <span class="req">*</span></label>
        <div class="radio-group">
            <?php foreach (Payment::METHODS as $method): ?>
                <label class="check-label">
                    <input type="radio" name="payment_method" value="<?= $method ?>" <?= $old['payment_method'] === $method ? 'checked' : '' ?>>
                    <img src="assets/img/<?= strtolower($method) ?>.png" alt="<?= $method ?>" title="<?= $method ?>" class="method-logo">
                </label>
            <?php endforeach; ?>
        </div>
        <?php if (isset($errors['payment_method'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['payment_method']) ?></small>
        <?php endif; ?>
    </div>
</div>
<div class="form-group">
    <label for="note">Note for the Tutor</label>
    <textarea id="note" name="note" rows="4" placeholder="Topics you want to study"><?= htmlspecialchars($old['note']) ?></textarea>
    <?php if (isset($errors['note'])): ?>
        <small class="field-error"><?= htmlspecialchars($errors['note']) ?></small>
    <?php endif; ?>
</div>
