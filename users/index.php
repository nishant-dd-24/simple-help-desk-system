<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireAdmin();

$limit = 15;
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;

$totalRecords = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalPages = ceil($totalRecords / $limit);
$totalPages = max(1, $totalPages);

$stmt = $pdo->prepare("
    SELECT
        id,
        name,
        email,
        role,
        status,
        created_at
    FROM users
    ORDER BY name
    LIMIT :limit OFFSET :offset
");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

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

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Users pagination" class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>
