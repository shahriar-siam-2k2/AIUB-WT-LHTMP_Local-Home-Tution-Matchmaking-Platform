<div class="form-row">
    <div class="form-group">
        <label for="attendance">Attendance <span class="req">*</span></label>
        <select id="attendance" name="attendance">
            <option value="">Select Attendance</option>
            <?= options(Progress::ATTENDANCE, $old['attendance']) ?>
        </select>
        <?php if (isset($errors['attendance'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['attendance']) ?></small>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="score">Test Score (0-100) <span class="req">*</span></label>
        <input type="text" id="score" name="score" value="<?= htmlspecialchars($old['score']) ?>">
        <?php if (isset($errors['score'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['score']) ?></small>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="syllabus">Syllabus Completed (0-100) <span class="req">*</span></label>
        <input type="text" id="syllabus" name="syllabus" value="<?= htmlspecialchars($old['syllabus']) ?>">
        <?php if (isset($errors['syllabus'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['syllabus']) ?></small>
        <?php endif; ?>
    </div>
</div>
<div class="form-group">
    <label for="notes">Remarks and Feedback <span class="req">*</span></label>
    <textarea id="notes" name="notes" rows="4"><?= htmlspecialchars($old['notes']) ?></textarea>
    <?php if (isset($errors['notes'])): ?>
        <small class="field-error"><?= htmlspecialchars($errors['notes']) ?></small>
    <?php endif; ?>
</div>
