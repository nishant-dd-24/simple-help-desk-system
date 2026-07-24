<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

<div class="mb-4">
    <label for="name" class="form-label fw-semibold">Name</label>
    <div class="input-group">
        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
        <input type="text" id="name" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= escape($name) ?>" required>
        <?php if (isset($errors['name'])): ?>
            <div class="invalid-feedback"><?= escape($errors['name']) ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="mb-4">
    <label for="email" class="form-label fw-semibold">Email</label>
    <div class="input-group">
        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
        <input type="email" id="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" value="<?= escape($email) ?>" required>
        <?php if (isset($errors['email'])): ?>
            <div class="invalid-feedback"><?= escape($errors['email']) ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="mb-4">
    <label for="password" class="form-label fw-semibold">
        <?= isset($isEdit) && $isEdit ? 'New Password' : 'Password' ?>
    </label>
    <div class="input-group">
        <span class="input-group-text bg-light"><i class="bi bi-key"></i></span>
        <input type="password" id="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" <?= isset($isEdit) && $isEdit ? '' : 'required' ?>>
        <?php if (isset($errors['password'])): ?>
            <div class="invalid-feedback"><?= escape($errors['password']) ?></div>
        <?php endif; ?>
    </div>
    <?php if (isset($isEdit) && $isEdit): ?>
        <div class="form-text text-muted mt-2">
            <i class="bi bi-info-circle me-1"></i> Leave blank to keep the current password.
        </div>
    <?php endif; ?>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <label for="role" class="form-label fw-semibold">Role</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-shield-check"></i></span>
            <select id="role" name="role" class="form-select <?= isset($errors['role']) ? 'is-invalid' : '' ?>">
                <option value="agent" <?= (isset($role) && $role === 'agent') ? 'selected' : '' ?>>Agent</option>
                <option value="admin" <?= (isset($role) && $role === 'admin') ? 'selected' : '' ?>>Administrator</option>
            </select>
            <?php if (isset($errors['role'])): ?>
                <div class="invalid-feedback"><?= escape($errors['role']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (isset($isEdit) && $isEdit): ?>
    <div class="col-md-6">
        <label for="status" class="form-label fw-semibold">Status</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-toggle-on"></i></span>
            <select id="status" name="status" class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>">
                <option value="active" <?= (isset($status) && $status === 'active') ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= (isset($status) && $status === 'inactive') ? 'selected' : '' ?>>Inactive</option>
            </select>
            <?php if (isset($errors['status'])): ?>
                <div class="invalid-feedback"><?= escape($errors['status']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
