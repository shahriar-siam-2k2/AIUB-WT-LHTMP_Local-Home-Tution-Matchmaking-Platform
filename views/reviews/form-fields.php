<div class="form-group">
    <label>Rating <span class="req">*</span></label>
    <div class="radio-group">
        <?php foreach (Review::RATINGS as $stars => $text): ?>
            <label class="check-label">
                <input type="radio" name="rating" value="<?= $stars ?>" <?= (int) $old['rating'] === $stars ? 'checked' : '' ?>>
                <span class="stars"><?= showStars($stars) ?></span> <?= htmlspecialchars($text) ?>
            </label>
        <?php endforeach; ?>
    </div>
    <?php if (isset($errors['rating'])): ?>
        <small class="field-error"><?= htmlspecialchars($errors['rating']) ?></small>
    <?php endif; ?>
</div>
<div class="form-group">
    <label for="title">Review Headline <span class="req">*</span></label>
    <input type="text" id="title" name="title" value="<?= htmlspecialchars($old['title']) ?>">
    <?php if (isset($errors['title'])): ?>
        <small class="field-error"><?= htmlspecialchars($errors['title']) ?></small>
    <?php endif; ?>
</div>
<div class="form-group">
    <label for="comments">Detailed Feedback <span class="req">*</span></label>
    <textarea id="comments" name="comments" rows="5"><?= htmlspecialchars($old['comments']) ?></textarea>
    <?php if (isset($errors['comments'])): ?>
        <small class="field-error"><?= htmlspecialchars($errors['comments']) ?></small>
    <?php endif; ?>
</div>
