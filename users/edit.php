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

    $errors = validate_user_details($name, $email);

    if ($passwordError = validate_password($password, false)) {
        $errors['password'] = $passwordError;
    }

    if ($id == $_SESSION['user_id']) {

        if ($role !== $user['role']) {
            $errors['role'] = 'You cannot change your own role.';
        }

        if ($status !== 'active') {
            $errors['status'] = 'You cannot deactivate your own account.';
        }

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

                <?php $isEdit = true; require '../includes/user_form.php'; ?>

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
