<input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

<div class="mb-3">
    <label for="name" class="form-label">
        Name
    </label>

    <input
        type="text"
        id="name"
        name="name"
        class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
        value="<?= escape($name) ?>"
        required
    >

    <?php if (isset($errors['name'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['name']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="email" class="form-label">
        Email
    </label>

    <input
        type="email"
        id="email"
        name="email"
        class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
        value="<?= escape($email) ?>"
        required
    >

    <?php if (isset($errors['email'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['email']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="password" class="form-label">
        <?= isset($isEdit) && $isEdit ? 'New Password' : 'Password' ?>
    </label>

    <input
        type="password"
        id="password"
        name="password"
        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
        <?= isset($isEdit) && $isEdit ? '' : 'required' ?>
    >

    <?php if (isset($isEdit) && $isEdit): ?>
        <div class="form-text">
            Leave blank to keep the current password.
        </div>
    <?php endif; ?>

    <?php if (isset($errors['password'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['password']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="role" class="form-label">
        Role
    </label>

    <select
        id="role"
        name="role"
        class="form-select <?= isset($errors['role']) ? 'is-invalid' : '' ?>"
    >
        <option value="agent" <?= (isset($role) && $role === 'agent') ? 'selected' : '' ?>>
            Agent
        </option>
        <option value="admin" <?= (isset($role) && $role === 'admin') ? 'selected' : '' ?>>
            Administrator
        </option>
    </select>

    <?php if (isset($errors['role'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['role']) ?>
        </div>
    <?php endif; ?>
</div>

<?php if (isset($isEdit) && $isEdit): ?>
<div class="mb-3">
    <label for="status" class="form-label">
        Status
    </label>

    <select
        id="status"
        name="status"
        class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>"
    >
        <option value="active" <?= (isset($status) && $status === 'active') ? 'selected' : '' ?>>
            Active
        </option>
        <option value="inactive" <?= (isset($status) && $status === 'inactive') ? 'selected' : '' ?>>
            Inactive
        </option>
    </select>

    <?php if (isset($errors['status'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['status']) ?>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>
