<?php
$pageTitle = 'Add Dispute';
$pageNote = 'Record a complaint between a student and a tutor';
$menu = 'disputes';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=dispute_create" novalidate>
        <?= csrfField() ?>
        <div class="form-row">
            <div class="form-group">
                <label for="complainant_id">Complainant <span class="req">*</span></label>
                <select id="complainant_id" name="complainant_id">
                    <option value="">Select Complainant</option>
                    <?php foreach ($people as $person): ?>
                        <option value="<?= (int) $person['id'] ?>" <?= (string) $person['id'] === $old['complainant_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($person['full_name'] . ' (' . $person['role'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['complainant_id'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['complainant_id']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="respondent_id">Respondent <span class="req">*</span></label>
                <select id="respondent_id" name="respondent_id">
                    <option value="">Select Respondent</option>
                    <?php foreach ($people as $person): ?>
                        <option value="<?= (int) $person['id'] ?>" <?= (string) $person['id'] === $old['respondent_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($person['full_name'] . ' (' . $person['role'] . ')') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['respondent_id'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['respondent_id']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="category">Category <span class="req">*</span></label>
                <select id="category" name="category">
                    <option value="">Select Category</option>
                    <?= options(Dispute::CATEGORIES, $old['category']) ?>
                </select>
                <?php if (isset($errors['category'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['category']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="priority">Priority <span class="req">*</span></label>
                <select id="priority" name="priority">
                    <option value="">Select Priority</option>
                    <?= options(Dispute::PRIORITIES, $old['priority']) ?>
                </select>
                <?php if (isset($errors['priority'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['priority']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="incident_date">Incident Date <span class="req">*</span></label>
                <input type="date" id="incident_date" name="incident_date" value="<?= htmlspecialchars($old['incident_date']) ?>" max="<?= date('Y-m-d') ?>">
                <?php if (isset($errors['incident_date'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['incident_date']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="description">Description <span class="req">*</span></label>
            <textarea id="description" name="description" rows="5"><?= htmlspecialchars($old['description']) ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['description']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Save Dispute</button>
            <a href="index.php?action=disputes" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
