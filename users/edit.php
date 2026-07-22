<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    flash_error('Invalid user ID.');
    header('Location: index.php');
    exit();
}

$stmt = $pdo->prepare("
    select
        id,
        name,
        email,
        role,
        status
    from users
    where id = :id
");

$stmt->bindParam(':id', $id);

$stmt->execute();

$user = $stmt->fetch();

if (!$user) {
    flash_error('User not found.');
    header('Location: index.php');
    exit();
}

$name = $user['name'];

$email = $user['email'];

$role = $user['role'];

$status = $user['status'];

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header('Location: edit.php?id=' . $id);
        exit();
    }

    $name = sanitize($_POST['name']);

    $email = sanitize($_POST['email']);

    $password = $_POST['password'];

    $role = sanitize($_POST['role']);

    $status = sanitize($_POST['status']);

    if ($id == $_SESSION['user_id']) {

        if ($role !== $user['role']) {
            $errors['role'] = 'You cannot change your own role.';
        }

        if ($status !== 'active') {
            $errors['status'] = 'You cannot deactivate your own account.';
        }

    }

    if (empty($name)) {
        $errors['name'] = 'Name is required.';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (!in_array($role, ['admin', 'agent'], true)) {
        $errors['role'] = 'Invalid role selected.';
    }

    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors['status'] = 'Invalid status selected.';
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            select id
            from users
            where email = :email
              and id != :id
        ");

        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id);

        $stmt->execute();

        if ($stmt->fetch()) {
            $errors['email'] = 'Email address already exists.';
        }

        if (empty($errors)) {

            try {
                if (empty($password)) {

                    $stmt = $pdo->prepare("
                        update users
                        set
                            name = :name,
                            email = :email,
                            role = :role,
                            status = :status
                        where id = :id
                    ");

                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':role', $role);
                    $stmt->bindParam(':status', $status);
                    $stmt->bindParam(':id', $id);

                    $stmt->execute();

                }

                else {

                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    $stmt = $pdo->prepare("
                        update users
                        set
                            name = :name,
                            email = :email,
                            password = :password,
                            role = :role,
                            status = :status
                        where id = :id
                    ");

                    $stmt->bindParam(':name', $name);
                    $stmt->bindParam(':email', $email);
                    $stmt->bindParam(':password', $hashedPassword);
                    $stmt->bindParam(':role', $role);
                    $stmt->bindParam(':status', $status);
                    $stmt->bindParam(':id', $id);

                    $stmt->execute();

                }

                flash_success('User updated successfully.');

                header('Location: index.php');
                exit();
            }
            catch (Exception $e) {
                error_log($e->getMessage());
                flash_error('Unable to update user.');
            }
        }
    }
}

?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Edit User</h2>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>

    </div>

    <?php if ($message = flash_success()): ?>

        <div class="alert alert-success">
            <?= escape($message) ?>
        </div>

    <?php endif; ?>

    <?php if ($message = flash_error()): ?>

        <div class="alert alert-danger">
            <?= escape($message) ?>
        </div>

    <?php endif; ?>

    <div class="card">

        <div class="card-body">

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= csrf_token() ?>"
                >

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
                        New Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                    >

                    <div class="form-text">
                        Leave blank to keep the current password.
                    </div>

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

                        <option value="agent" <?= $role === 'agent' ? 'selected' : '' ?>>
                            Agent
                        </option>

                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>
                            Administrator
                        </option>

                    </select>

                    <?php if (isset($errors['role'])): ?>

                        <div class="invalid-feedback">
                            <?= escape($errors['role']) ?>
                        </div>

                    <?php endif; ?>

                </div>

                <div class="mb-3">

                    <label for="status" class="form-label">
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="form-select <?= isset($errors['status']) ? 'is-invalid' : '' ?>"
                    >

                        <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>
                            Active
                        </option>

                        <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>
                            Inactive
                        </option>

                    </select>

                    <?php if (isset($errors['status'])): ?>

                        <div class="invalid-feedback">
                            <?= escape($errors['status']) ?>
                        </div>

                    <?php endif; ?>

                </div>

                <div>

                    <button type="submit" class="btn btn-primary">
                        Update User
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
