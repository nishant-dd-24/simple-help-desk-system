<?php

require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

$isAdmin = $_SESSION['user_role'] === 'admin';

$userId = $_SESSION['user_id'];

$whereClause = '';
$params = [];
$conditions = [];

if (!$isAdmin) {
    $conditions[] = '(t.assigned_to = :assignedUserId OR t.created_by = :createdUserId)';
    $params[':assignedUserId'] = $userId;
    $params[':createdUserId'] = $userId;
}

$statusFilter = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$priorityFilter = isset($_GET['priority']) ? sanitize($_GET['priority']) : '';

if ($statusFilter !== '') {
    $conditions[] = 't.status = :statusFilter';
    $params[':statusFilter'] = $statusFilter;
}

if ($priorityFilter !== '') {
    $conditions[] = 't.priority = :priorityFilter';
    $params[':priorityFilter'] = $priorityFilter;
}

if (!empty($conditions)) {
    $whereClause = 'WHERE ' . implode(' AND ', $conditions);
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
    <h2 class="mb-0 fw-bold tracking-tight">Tickets</h2>
    <a href="create.php" class="btn btn-primary fw-semibold shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Create Ticket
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

<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4 col-lg-3">
                <label for="status" class="form-label fw-semibold text-muted small text-uppercase">Status</label>
                <select id="status" name="status" class="form-select bg-light">
                    <option value="">All Statuses</option>
                    <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>Open</option>
                    <option value="assigned" <?= $statusFilter === 'assigned' ? 'selected' : '' ?>>Assigned</option>
                    <option value="in_progress" <?= $statusFilter === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                    <option value="resolved" <?= $statusFilter === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                    <option value="closed" <?= $statusFilter === 'closed' ? 'selected' : '' ?>>Closed</option>
                    <option value="reopened" <?= $statusFilter === 'reopened' ? 'selected' : '' ?>>Reopened</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-3">
                <label for="priority" class="form-label fw-semibold text-muted small text-uppercase">Priority</label>
                <select id="priority" name="priority" class="form-select bg-light">
                    <option value="">All Priorities</option>
                    <option value="low" <?= $priorityFilter === 'low' ? 'selected' : '' ?>>Low</option>
                    <option value="medium" <?= $priorityFilter === 'medium' ? 'selected' : '' ?>>Medium</option>
                    <option value="high" <?= $priorityFilter === 'high' ? 'selected' : '' ?>>High</option>
                    <option value="urgent" <?= $priorityFilter === 'urgent' ? 'selected' : '' ?>>Urgent</option>
                </select>
            </div>
            <div class="col-md-4 col-lg-6 d-flex gap-2">
                <button type="submit" class="btn btn-secondary fw-semibold px-4"><i class="bi bi-funnel me-1"></i> Filter</button>
                <a href="index.php" class="btn btn-outline-secondary fw-semibold px-4"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
            <tr>
                <th class="ps-4 py-3 text-uppercase text-secondary small fw-semibold">Ticket No</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Subject</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Category</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Priority</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Status</th>
                <th class="py-3 text-uppercase text-secondary small fw-semibold">Created</th>
                <th class="text-end pe-4 py-3 text-uppercase text-secondary small fw-semibold">Actions</th>
            </tr>
            </thead>
            <tbody class="border-top-0">
            <?php if (empty($tickets)): ?>
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                        <p class="mb-0 fw-medium">No tickets found.</p>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td class="ps-4 fw-medium text-primary"><?= escape($ticket['ticket_no']) ?></td>
                        <td><span class="fw-medium text-dark"><?= escape($ticket['subject']) ?></span></td>
                        <td class="text-muted"><?= escape($ticket['category_name']) ?></td>
                        <td>
                            <span class="badge <?= get_priority_badge_class($ticket['priority']) ?> rounded-pill px-3 py-2">
                                <?= escape(ucfirst($ticket['priority'])) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge <?= get_status_badge_class($ticket['status']) ?> rounded-pill px-3 py-2">
                                <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>
                            </span>
                        </td>
                        <td class="text-muted small">
                            <i class="bi bi-clock me-1"></i><?= escape(date('M j, Y g:i A', strtotime($ticket['created_at']))) ?>
                        </td>
                        <td class="text-end pe-4">
                            <div class="btn-group shadow-sm" role="group">
                                <a href="view.php?id=<?= escape($ticket['id']) ?>" class="btn btn-sm btn-light text-primary border" title="View Ticket">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="edit.php?id=<?= escape($ticket['id']) ?>" class="btn btn-sm btn-light text-secondary border" title="Edit Ticket">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <?php if ($_SESSION['user_role'] === 'admin' && $ticket['status'] !== 'closed'): ?>
                                    <a href="assign.php?id=<?= escape($ticket['id']) ?>" class="btn btn-sm btn-light text-success border" title="<?= $ticket['assigned_to'] ? 'Reassign' : 'Assign' ?>">
                                        <i class="bi bi-person-plus"></i>
                                    </a>
                                <?php endif; ?>
                                <?php if (!empty(get_allowed_status_transitions($ticket['status']))): ?>
                                    <a href="update_status.php?id=<?= escape($ticket['id']) ?>" class="btn btn-sm btn-light text-warning border" title="Update Status">
                                        <i class="bi bi-arrow-left-right"></i>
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
</div>

<?php if ($totalPages > 1): 
    $queryString = $_GET;
    unset($queryString['page']);
    $baseQuery = http_build_query($queryString);
    $baseQuery = $baseQuery ? $baseQuery . '&' : '';
?>
    <nav aria-label="Tickets pagination" class="mt-4 mb-4">
        <ul class="pagination justify-content-center">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link shadow-sm" href="?<?= $baseQuery ?>page=<?= $page - 1 ?>"><i class="bi bi-chevron-left"></i> Previous</a>
            </li>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                    <a class="page-link shadow-sm" href="?<?= $baseQuery ?>page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                <a class="page-link shadow-sm" href="?<?= $baseQuery ?>page=<?= $page + 1 ?>">Next <i class="bi bi-chevron-right"></i></a>
            </li>
        </ul>
    </nav>
<?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
