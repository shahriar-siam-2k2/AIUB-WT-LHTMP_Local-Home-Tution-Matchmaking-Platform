<div class="form-row">
    <div class="form-group">
        <label for="name">Subject <span class="req">*</span></label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name']) ?>" placeholder="e.g. Higher Mathematics">
        <?php if (isset($errors['name'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['name']) ?></small>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="level">Target Class <span class="req">*</span></label>
        <select id="level" name="level">
            <option value="">Select Target Class</option>
            <?= options(Subject::LEVELS, $old['level']) ?>
        </select>
        <?php if (isset($errors['level'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['level']) ?></small>
        <?php endif; ?>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="curriculum">Curriculum <span class="req">*</span></label>
        <select id="curriculum" name="curriculum">
            <option value="">Select Curriculum</option>
            <?= options(Subject::CURRICULUMS, $old['curriculum']) ?>
        </select>
        <?php if (isset($errors['curriculum'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['curriculum']) ?></small>
        <?php endif; ?>
    </div>
    <div class="form-group">
        <label for="mode">Teaching Mode <span class="req">*</span></label>
        <select id="mode" name="mode">
            <option value="">Select Teaching Mode</option>
            <?= options(Subject::MODES, $old['mode']) ?>
        </select>
        <?php if (isset($errors['mode'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['mode']) ?></small>
        <?php endif; ?>
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="fee">Tuition Fee (tk / month) <span class="req">*</span></label>
        <input type="text" id="fee" name="fee" value="<?= htmlspecialchars($old['fee']) ?>" placeholder="1000 to 25000">
        <?php if (isset($errors['fee'])): ?>
            <small class="field-error"><?= htmlspecialchars($errors['fee']) ?></small>
        <?php endif; ?>
    </div>
</div>
<div class="form-group">
    <label for="description">Description</label>
    <textarea id="description" name="description" rows="4" placeholder="What will the student learn?"><?= htmlspecialchars($old['description']) ?></textarea>
    <?php if (isset($errors['description'])): ?>
        <small class="field-error"><?= htmlspecialchars($errors['description']) ?></small>
    <?php endif; ?>
</div>
