<?php
$pageTitle = 'Resolve Dispute';
$pageNote = $dispute['complainant_name'] . ' against ' . $dispute['respondent_name'];
$menu = 'disputes';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <p class="form-summary">
        <strong><?= htmlspecialchars($dispute['category']) ?></strong> <?= badge($dispute['priority']) ?> <?= badge($dispute['status']) ?><br>
        <?= htmlspecialchars($dispute['description']) ?>
    </p>
    <form method="POST" action="index.php?action=dispute_resolve&id=<?= (int) $dispute['id'] ?>" novalidate>
        <?= csrfField() ?>
        <div class="form-group">
            <label for="verdict">Verdict <span class="req">*</span></label>
            <select id="verdict" name="verdict">
                <option value="">Select Verdict</option>
                <?= options(Dispute::VERDICTS, $old['verdict']) ?>
            </select>
            <?php if (isset($errors['verdict'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['verdict']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="ruling_notes">Ruling Notes <span class="req">*</span></label>
            <textarea id="ruling_notes" name="ruling_notes" rows="5"><?= htmlspecialchars($old['ruling_notes']) ?></textarea>
            <?php if (isset($errors['ruling_notes'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['ruling_notes']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-success">Resolve Dispute</button>
            <a href="index.php?action=disputes" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
