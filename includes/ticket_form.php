<div class="mb-4">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <label for="requester_name" class="form-label fw-semibold">Requester Name</label>
    <div class="input-group">
        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
        <input type="text" class="form-control <?= isset($errors['requester_name']) ? 'is-invalid' : '' ?>" id="requester_name" name="requester_name" value="<?= escape($requesterName) ?>" required>
        <?php if (isset($errors['requester_name'])): ?>
            <div class="invalid-feedback"><?= escape($errors['requester_name']) ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="mb-4">
    <label for="requester_email" class="form-label fw-semibold">Requester Email</label>
    <div class="input-group">
        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
        <input type="email" class="form-control <?= isset($errors['requester_email']) ? 'is-invalid' : '' ?>" id="requester_email" name="requester_email" value="<?= escape($requesterEmail) ?>" required>
        <?php if (isset($errors['requester_email'])): ?>
            <div class="invalid-feedback"><?= escape($errors['requester_email']) ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="mb-4">
    <label for="subject" class="form-label fw-semibold">Subject</label>
    <div class="input-group">
        <span class="input-group-text bg-light"><i class="bi bi-chat-left-text"></i></span>
        <input type="text" class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>" id="subject" name="subject" value="<?= escape($subject) ?>" required>
        <?php if (isset($errors['subject'])): ?>
            <div class="invalid-feedback"><?= escape($errors['subject']) ?></div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <label for="category_id" class="form-label fw-semibold">Category</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-folder2-open"></i></span>
            <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id" required>
                <option value="">Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= $categoryId == $category['id'] ? 'selected' : '' ?>><?= escape($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?>
                <div class="invalid-feedback"><?= escape($errors['category_id']) ?></div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-md-6">
        <label for="priority" class="form-label fw-semibold">Priority</label>
        <div class="input-group">
            <span class="input-group-text bg-light"><i class="bi bi-exclamation-circle"></i></span>
            <select class="form-select <?= isset($errors['priority']) ? 'is-invalid' : '' ?>" id="priority" name="priority" required>
                <option value="">Select Priority</option>
                <?php foreach ($priorities as $value => $label): ?>
                    <option value="<?= $value ?>" <?= $priority === $value ? 'selected' : '' ?>><?= $label ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['priority'])): ?>
                <div class="invalid-feedback"><?= escape($errors['priority']) ?></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="mb-4">
    <label for="description" class="form-label fw-semibold">Description</label>
    <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?> shadow-sm" id="description" name="description" rows="6" required><?= escape($description) ?></textarea>
    <?php if (isset($errors['description'])): ?>
        <div class="invalid-feedback"><?= escape($errors['description']) ?></div>
    <?php endif; ?>
</div>
