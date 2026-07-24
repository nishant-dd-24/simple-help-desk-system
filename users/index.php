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
    <h2 class="mb-0 fw-bold tracking-tight">User Management</h2>
    <a href="create.php" class="btn btn-primary fw-semibold shadow-sm">
        <i class="bi bi-person-plus me-1"></i> Add User
    </a>
</div>

<?php if ($message = flash_success()): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <div><?= escape($message) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($message = flash_error()): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
        <div><?= escape($message) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th class="ps-4 py-3 text-uppercase text-secondary small fw-semibold">Name</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Email</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Role</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Status</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Created</th>
                <th class="text-end pe-4 py-3 text-uppercase text-secondary small fw-semibold">Action</th>
            </tr>
            </thead>
            <tbody class="border-top-0">
            <?php if (empty($users)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-people fs-1 d-block mb-3 opacity-50"></i>
                        <p class="mb-0 fw-medium">No users found.</p>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="ps-4 fw-medium text-dark">
                            <i class="bi bi-person-circle text-muted me-2"></i><?= escape($user['name']) ?>
                        </td>
                        <td class="text-muted"><?= escape($user['email']) ?></td>
                        <td>
                            <?php if ($user['role'] === 'admin'): ?>
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle rounded-pill px-3 py-2">
                                    <i class="bi bi-shield-lock me-1"></i> Administrator
                                </span>
                            <?php else: ?>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-3 py-2">
                                    <i class="bi bi-person-badge me-1"></i> Agent
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['status'] === 'active'): ?>
                                <span class="badge bg-success rounded-pill px-3 py-2">Active</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill px-3 py-2">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small">
                            <i class="bi bi-clock me-1"></i><?= escape(date('M j, Y g:i A', strtotime($user['created_at']))) ?>
                        </td>
                        <td class="text-end pe-4">
                            <a href="edit.php?id=<?= escape($user['id']) ?>" class="btn btn-sm btn-light text-primary border shadow-sm" title="Edit User">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($totalPages > 1): ?>
    <nav aria-label="Users pagination" class="mt-4 mb-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link shadow-sm" href="?page=<?= $page - 1 ?>"><i class="bi bi-chevron-left"></i> Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                    <a class="page-link shadow-sm" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link shadow-sm" href="?page=<?= $page + 1 ?>">Next <i class="bi bi-chevron-right"></i></a>
            </li>
        </ul>
    </nav>
<?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>
