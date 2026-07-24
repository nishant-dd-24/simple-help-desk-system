<?php

require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

$isAdmin = $_SESSION['user_role'] === 'admin';

$userId = $_SESSION['user_id'];

$whereClause = '';

$params = [];

if (!$isAdmin) {
    $whereClause = 'WHERE t.assigned_to = :assignedUserId OR t.created_by = :createdUserId';
    $params[':assignedUserId'] = $userId;
    $params[':createdUserId'] = $userId;
}

$limit = 15;
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
$page = max(1, $page);
$offset = ($page - 1) * $limit;

$countStmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM tickets t 
    {$whereClause}
");
foreach ($params as $param => $value) {
    $countStmt->bindValue($param, $value, PDO::PARAM_INT);
}
$countStmt->execute();
$totalRecords = (int) $countStmt->fetchColumn();
$totalPages = ceil($totalRecords / $limit);
$totalPages = max(1, $totalPages);

$stmt = $pdo->prepare("
    SELECT
        t.id,
        t.ticket_no,
        t.subject,
        t.status,
        t.priority,
        t.created_at,
        t.updated_at,
        t.assigned_to,
        c.name AS category_name
    FROM tickets t
    INNER JOIN categories c
        ON c.id = t.category_id
    {$whereClause}
    ORDER BY t.created_at DESC
    LIMIT :limit OFFSET :offset
");

foreach ($params as $param => $value) {
    $stmt->bindValue($param, $value, PDO::PARAM_INT);
}
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$tickets = $stmt->fetchAll();

?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="mb-0">Tickets</h2>

        <a href="create.php" class="btn btn-primary">
            Create Ticket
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
                <th>Ticket No</th>
                <th>Subject</th>
                <th>Category</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
            </thead>

            <tbody>
            <?php if (empty($tickets)): ?>

                <tr>
                    <td colspan="7" class="text-center">
                        No tickets found.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($tickets as $ticket): ?>

                    <tr>
                        <td><?= escape($ticket['ticket_no']) ?></td>

                        <td><?= escape($ticket['subject']) ?></td>

                        <td><?= escape($ticket['category_name']) ?></td>

                        <td>
                            <span class="badge <?= get_priority_badge_class($ticket['priority'])?>">
                            <?= escape(ucfirst($ticket['priority'])) ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge <?= get_status_badge_class($ticket['status']) ?>">
                                <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>
                            </span>
                        </td>

                        <td><?= escape($ticket['created_at']) ?></td>

                        <td>
                            <div class="btn-group" role="group">

                                <a
                                    href="view.php?id=<?= escape($ticket['id']) ?>"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    View
                                </a>

                                <a
                                        href="edit.php?id=<?= escape($ticket['id']) ?>"
                                        class="btn btn-sm btn-outline-secondary"
                                >
                                    Edit
                                </a>

                                <?php if ($_SESSION['user_role'] === 'admin' && $ticket['status'] !== 'closed'): ?>
                                    <a
                                            href="assign.php?id=<?= escape($ticket['id']) ?>"
                                            class="btn btn-sm btn-outline-success"
                                    >
                                        <?= $ticket['assigned_to'] ? 'Reassign' : 'Assign' ?>
                                    </a>
                                <?php endif; ?>

                                <?php if (!empty(get_allowed_status_transitions($ticket['status']))): ?>
                                    <a
                                            href="update_status.php?id=<?= escape($ticket['id']) ?>"
                                            class="btn btn-sm btn-outline-warning"
                                    >
                                        Status
                                    </a>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>
            </tbody>

        </table>

    </div>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Tickets pagination" class="mt-4">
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
