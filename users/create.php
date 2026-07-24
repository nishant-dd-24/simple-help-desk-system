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

    $errors = validate_user_details($name, $email);

    if ($passwordError = validate_password($password, true)) {
        $errors['password'] = $passwordError;
    }

    if (!in_array($role, ['admin', 'agent'], true)) {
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

                if ($e instanceof PDOException && $e->getCode() == 23000) {
                    flash_error('Email address already exists.');
                } else {
                    error_log($e->getMessage());
                    flash_error('Unable to create user.');
                }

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

                <?php require '../includes/user_form.php'; ?>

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
