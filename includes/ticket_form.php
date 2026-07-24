<div class="mb-3">
    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

    <label for="requester_name" class="form-label">
        Requester Name
    </label>

    <input
        type="text"
        class="form-control <?= isset($errors['requester_name']) ? 'is-invalid' : '' ?>"
        id="requester_name"
        name="requester_name"
        value="<?= escape($requesterName) ?>"
        required
    >

    <?php if (isset($errors['requester_name'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['requester_name']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="requester_email" class="form-label">
        Requester Email
    </label>

    <input
        type="email"
        class="form-control <?= isset($errors['requester_email']) ? 'is-invalid' : '' ?>"
        id="requester_email"
        name="requester_email"
        value="<?= escape($requesterEmail) ?>"
        required
    >

    <?php if (isset($errors['requester_email'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['requester_email']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="subject" class="form-label">
        Subject
    </label>

    <input
        type="text"
        class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>"
        id="subject"
        name="subject"
        value="<?= escape($subject) ?>"
        required
    >

    <?php if (isset($errors['subject'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['subject']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="category_id" class="form-label">
        Category
    </label>

    <select
        class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>"
        id="category_id"
        name="category_id"
        required
    >
        <option value="">Select Category</option>

        <?php foreach ($categories as $category): ?>
            <option
                value="<?= $category['id'] ?>"
                <?= $categoryId == $category['id'] ? 'selected' : '' ?>
            >
                <?= escape($category['name']) ?>
            </option>
        <?php endforeach; ?>

    </select>
    <?php if (isset($errors['category_id'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['category_id']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="priority" class="form-label">
        Priority
    </label>

    <select
        class="form-select <?= isset($errors['priority']) ? 'is-invalid' : '' ?>"
        id="priority"
        name="priority"
        required
    >
        <option value="">Select Priority</option>

        <?php foreach ($priorities as $value => $label): ?>
            <option
                value="<?= $value ?>"
                <?= $priority === $value ? 'selected' : '' ?>
            >
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php if (isset($errors['priority'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['priority']) ?>
        </div>
    <?php endif; ?>
</div>

<div class="mb-3">
    <label for="description" class="form-label">
        Description
    </label>

    <textarea
        class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
        id="description"
        name="description"
        rows="6"
        required
    ><?= escape($description) ?></textarea>
    <?php if (isset($errors['description'])): ?>
        <div class="invalid-feedback">
            <?= escape($errors['description']) ?>
        </div>
    <?php endif; ?>
</div>
