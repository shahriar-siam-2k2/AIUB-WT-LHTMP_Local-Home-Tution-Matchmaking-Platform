<?php
// Shared by registration, add user, edit user and edit profile
$showRole = $showRole ?? true;
$showStatus = $showStatus ?? false;
$lockArea = $lockArea ?? false;
$passwordRequired = $passwordRequired ?? true;

$removePicture = $_POST['remove_picture'] ?? '';
$picture = $removePicture === '1' ? null : ($user['picture'] ?? null);
$hasGrade = $old['role'] === 'Tutor' || $old['role'] === 'Student';
?>
<input type="hidden" id="user_id" value="<?= (int) ($user['id'] ?? 0) ?>">

<?php if ($showRole): ?>
    <fieldset class="form-fieldset">
        <legend>Account</legend>
        <div class="form-row">
            <div class="form-group">
                <label for="role">User Type <span class="req">*</span></label>
                <select id="role" name="role">
                    <option value="">Select User Type</option>
                    <?= options(User::ROLES, $old['role']) ?>
                </select>
                <?php if (isset($errors['role'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['role']) ?></small>
                <?php endif; ?>
            </div>
            <?php if ($showStatus): ?>
                <div class="form-group">
                    <label for="status">Account Status <span class="req">*</span></label>
                    <select id="status" name="status">
                        <?= options(User::STATUSES, $old['status']) ?>
                    </select>
                    <?php if (isset($errors['status'])): ?>
                        <small class="field-error"><?= htmlspecialchars($errors['status']) ?></small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </fieldset>
<?php endif; ?>

<fieldset class="form-fieldset">
    <legend>Profile Image</legend>
    <div class="avatar-box">
        <img src="<?= htmlspecialchars(pictureUrl($picture)) ?>" id="picturePreview" alt="Profile picture" class="avatar-large">
        <div class="form-group">
            <label for="picture">Upload Profile Image (Optional: JPG, PNG or GIF, maximum 2 MB)</label>
            <div class="file-row">
                <input type="file" id="picture" name="picture" accept="image/*">
                <button type="button" class="btn-danger" id="removePicture">Remove Profile Picture</button>
            </div>
            <input type="hidden" id="remove_picture" name="remove_picture" value="<?= htmlspecialchars($removePicture) ?>">
            <?php if (isset($errors['picture'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['picture']) ?></small>
            <?php endif; ?>
        </div>
    </div>
</fieldset>

<fieldset class="form-fieldset">
    <legend>Personal Information</legend>
    <div class="form-row">
        <div class="form-group">
            <label for="full_name">Full Name <span class="req">*</span></label>
            <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($old['full_name']) ?>" placeholder="Enter your full name">
            <?php if (isset($errors['full_name'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['full_name']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Gender <span class="req">*</span></label>
            <div class="radio-group">
                <?php foreach (User::GENDERS as $gender): ?>
                    <label class="check-label">
                        <input type="radio" name="gender" value="<?= htmlspecialchars($gender) ?>" <?= $old['gender'] === $gender ? 'checked' : '' ?>>
                        <?= htmlspecialchars($gender) ?>
                    </label>
                <?php endforeach; ?>
            </div>
            <?php if (isset($errors['gender'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['gender']) ?></small>
            <?php endif; ?>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="email">Email Address <span class="req">*</span></label>
            <input type="text" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" placeholder="example@gmail.com">
            <small class="field-error" id="emailTaken"><?= htmlspecialchars($errors['email'] ?? '') ?></small>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number <span class="req">*</span></label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($old['phone']) ?>" placeholder="11-digit number (e.g. 017XXXXXXXX)" maxlength="11">
            <small class="field-error" id="phoneTaken"><?= htmlspecialchars($errors['phone'] ?? '') ?></small>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group">
            <label for="dob">Date of Birth <span class="req">*</span></label>
            <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($old['dob']) ?>">
            <?php if (isset($errors['dob'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['dob']) ?></small>
            <?php endif; ?>
        </div>
    </div>
</fieldset>

<fieldset class="form-fieldset">
    <legend>Location Details</legend>
    <?php if ($lockArea): ?>
        <p><?= htmlspecialchars($old['area'] . ', ' . $old['division']) ?></p>
        <small class="text-muted">Only an admin can change the area of a coordinator.</small>
    <?php else: ?>
        <div class="form-row">
            <div class="form-group">
                <label for="division">Division <span class="req">*</span></label>
                <select id="division" name="division">
                    <option value="">Select Division</option>
                    <?= options(array_keys(User::AREAS), $old['division']) ?>
                </select>
                <?php if (isset($errors['division'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['division']) ?></small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="area">Area <span class="req">*</span></label>
                <select id="area" name="area">
                    <option value="">Select Area</option>
                    <?= options(User::AREAS[$old['division']] ?? [], $old['area']) ?>
                </select>
                <?php if (isset($errors['area'])): ?>
                    <small class="field-error"><?= htmlspecialchars($errors['area']) ?></small>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</fieldset>

<fieldset class="form-fieldset <?= $hasGrade ? '' : 'hidden' ?>" id="gradeSection">
    <legend>Academic Information</legend>
    <div class="form-row">
        <div class="form-group">
            <label for="grade">Grade <span class="req">*</span></label>
            <select id="grade" name="grade">
                <option value="">Select Grade</option>
                <?= options(User::GRADES, $old['grade']) ?>
            </select>
            <?php if (isset($errors['grade'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['grade']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="detailed_grade">Detailed Grade <span class="req">*</span></label>
            <input type="text" id="detailed_grade" name="detailed_grade" value="<?= htmlspecialchars($old['detailed_grade']) ?>" placeholder="e.g. Science / BSc. EEE, BUET">
            <?php if (isset($errors['detailed_grade'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['detailed_grade']) ?></small>
            <?php endif; ?>
        </div>
    </div>
</fieldset>

<fieldset class="form-fieldset">
    <legend>Security</legend>
    <?php if (!$passwordRequired): ?>
        <p class="text-muted">Leave both fields empty to keep the current password.</p>
    <?php endif; ?>
    <div class="form-row">
        <div class="form-group">
            <label for="password">Password <?php if ($passwordRequired): ?><span class="req">*</span><?php endif; ?></label>
            <div class="password-input-wrap">
                <input type="password" id="password" name="password" placeholder="At least 8 characters and 1 digit">
                <button type="button" class="btn-toggle-password" id="togglePassword">
                    <img src="assets/img/eye.svg" id="passwordIcon" alt="Show password">
                </button>
            </div>
            <?php if (isset($errors['password'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['password']) ?></small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label for="confirm_password">Confirm Password <?php if ($passwordRequired): ?><span class="req">*</span><?php endif; ?></label>
            <div class="password-input-wrap">
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password">
                <button type="button" class="btn-toggle-password" id="toggleConfirm">
                    <img src="assets/img/eye.svg" id="confirmIcon" alt="Show password">
                </button>
            </div>
            <?php if (isset($errors['confirm_password'])): ?>
                <small class="field-error"><?= htmlspecialchars($errors['confirm_password']) ?></small>
            <?php endif; ?>
        </div>
    </div>
</fieldset>
