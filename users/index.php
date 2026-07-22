<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$stmt = $pdo->query("
    SELECT
        id,
        name,
        email,
        role,
        status,
        created_at
    FROM users
    ORDER BY name
");

$users = $stmt->fetchAll();

?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>User Management</h2>

        <a href="create.php" class="btn btn-primary">
            Add User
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

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">

            <tr>

                <th>Name</th>

                <th>Email</th>

                <th>Role</th>

                <th>Status</th>

                <th>Created</th>

                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            <?php if (empty($users)): ?>

                <tr>

                    <td colspan="6" class="text-center">

                        No users found.

                    </td>

                </tr>

            <?php else: ?>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td>
                        <?= escape($user['name']) ?>
                    </td>

                    <td>
                        <?= escape($user['email']) ?>
                    </td>

                    <td>

                        <?php if ($user['role'] === 'admin'): ?>

                            <span class="badge bg-danger">
                Administrator
            </span>

                        <?php else: ?>

                            <span class="badge bg-primary">
                Agent
            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <?php if ($user['status'] === 'active'): ?>

                            <span class="badge bg-success">
                Active
            </span>

                        <?php else: ?>

                            <span class="badge bg-secondary">
                Inactive
            </span>

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= escape($user['created_at']) ?>
                    </td>

                    <td>

                        <a
                            href="edit.php?id=<?= escape($user['id']) ?>"
                            class="btn btn-sm btn-outline-primary"
                        >
                            Edit
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php require_once '../includes/footer.php'; ?>
