<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$name = '';

$email = '';

$role = 'agent';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header('Location: create.php');
        exit();
    }

    $name = sanitize($_POST['name']);

    $email = sanitize($_POST['email']);

    $password = $_POST['password'];

    $role = sanitize($_POST['role']);

    if (empty($name)) {
        $errors['name'] = 'Name is required.';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    }

    if (!in_array($role, ['admin', 'agent'])) {
        $errors['role'] = 'Invalid role selected.';
    }

    if (empty($errors)) {

        $stmt = $pdo->prepare("
            select id
            from users
            where email = :email
        ");

        $stmt->bindParam(':email', $email);

        $stmt->execute();

        if ($stmt->fetch()) {
            $errors['email'] = 'Email address already exists.';
        }
        if (empty($errors)) {
            try {

                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("
                    insert into users (
                        name,
                        email,
                        password,
                        role
                    )
                    values (
                        :name,
                        :email,
                        :password,
                        :role
                    )
                ");

                $stmt->bindParam(':name', $name);
                $stmt->bindParam(':email', $email);
                $stmt->bindParam(':password', $hashedPassword);
                $stmt->bindParam(':role', $role);

                $stmt->execute();

                flash_success('User created successfully.');

                header('Location: index.php');
                exit();

            } catch (Exception $e) {

                error_log($e->getMessage());

                flash_error('Unable to create user.');

            }
        }
    }

}

?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>Create User</h2>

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
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        required
                    >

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

                <div>

                    <button type="submit" class="btn btn-primary">
                        Create User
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