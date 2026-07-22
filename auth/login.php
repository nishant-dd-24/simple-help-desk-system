<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (isLoggedIn()) {
    header('Location: /dashboard/index.php');
    exit();
}

$email = '';
$password = '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf_token'] ?? null)) {

        flash_error('Invalid CSRF token.');

        header('Location: login.php');

        exit();
    }
    $email = sanitize($_POST['email']);

    $password = $_POST['password'] ?? '';

    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address.';
    }

    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            SELECT
                id,
                name,
                email,
                password,
                role,
                status
            FROM users
            WHERE email = :email
            LIMIT 1
        ");

        $stmt->bindParam(':email', $email);

        $stmt->execute();

        $user = $stmt->fetch();

        if (
            !$user ||
            !password_verify($password, $user['password'])
        ) {

            $errors['login'] = 'Invalid email or password.';
        }
        elseif ($user['status'] !== 'active') {

            $errors['login'] = 'Your account has been deactivated.';
        }
        else {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];

            $_SESSION['user_name'] = $user['name'];

            $_SESSION['user_email'] = $user['email'];

            $_SESSION['user_role'] = $user['role'];

            flash_success('Welcome back!');
            header('Location: /dashboard/index.php');
            exit();
        }

    }

}

?>

<?php require_once '../includes/header.php'; ?>

<div class="row justify-content-center">

    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm">

            <div class="card-header">
                <h3 class="mb-0">Login</h3>
            </div>

            <div class="card-body">
                <?php if ($message = flash_error()): ?>

                    <div class="alert alert-danger">

                        <?= escape($message) ?>

                    </div>

                <?php endif; ?>
                <?php if (isset($errors['login'])): ?>

                    <div class="alert alert-danger">

                        <?= escape($errors['login']) ?>

                    </div>

                <?php endif; ?>
                <form method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= csrf_token() ?>"
                    >
                    <div class="mb-3">

                        <label
                            for="email"
                            class="form-label"
                        >
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                            value="<?= escape($email) ?>"
                        >

                        <?php if (isset($errors['email'])): ?>

                            <div class="invalid-feedback">

                                <?= escape($errors['email']) ?>

                            </div>

                        <?php endif; ?>

                    </div>
                    <div class="mb-3">

                        <label
                            for="password"
                            class="form-label"
                        >
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                        >

                        <?php if (isset($errors['password'])): ?>

                            <div class="invalid-feedback">

                                <?= escape($errors['password']) ?>

                            </div>

                        <?php endif; ?>

                    </div>
                    <div class="d-grid">

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Login
                        </button>

                    </div>
                </form>

            </div>

        </div>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
