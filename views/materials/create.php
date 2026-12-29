<?php
$pageTitle = 'Upload Material';
$pageNote = 'Share notes, worksheets and past papers';
$menu = 'materials';
$scripts = ['material-file.js'];
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/alerts.php';
?>
<section class="section-block form-body">
    <form method="POST" action="index.php?action=material_create" enctype="multipart/form-data" novalidate>
        <?= csrfField() ?>
        <div class="form-row">
            <div class="form-group">
                <label for="title">Material Title <span class="req">*</span></label>
                <input type="text" id="title" name="title" value="<?= htmlspecialchars($old['title']) ?>">
                <?php if (isset($errors['title'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['title']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="subject">Subject <span class="req">*</span></label>
                <select id="subject" name="subject">
                    <option value="">Select Subject</option>
                    <?= options(Material::SUBJECTS, $old['subject']) ?>
                </select>
                <?php if (isset($errors['subject'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['subject']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="grade">Target Grade <span class="req">*</span></label>
                <select id="grade" name="grade">
                    <option value="">Select Target Grade</option>
                    <?= options(Material::GRADES, $old['grade']) ?>
                </select>
                <?php if (isset($errors['grade'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['grade']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="type">Category <span class="req">*</span></label>
                <select id="type" name="type">
                    <option value="">Select Category</option>
                    <?= options(Material::TYPES, $old['type']) ?>
                </select>
                <?php if (isset($errors['type'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['type']) ?></small>
                <?php endif; ?>
            </div>
        </div>
        <div class="form-group">
            <label for="file">File <span class="req">*</span> (PDF, DOCX, PPTX or ZIP, maximum 10 MB)</label>
            <div class="file-row">
                <input type="file" id="file" name="file" accept=".pdf,.docx,.pptx,.zip">
                <button type="button" class="btn-danger" id="removeFile">Remove File</button>
            </div>
            <?php if (isset($errors['file'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['file']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="notes">Description <span class="req">*</span></label>
            <textarea id="notes" name="notes" rows="4"><?= htmlspecialchars($old['notes']) ?></textarea>
            <?php if (isset($errors['notes'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['notes']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn-primary">Upload</button>
            <a href="index.php?action=materials" class="btn-secondary">Cancel</a>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
