<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$isAdmin = $_SESSION['user_role'] === 'admin';

$userId = $_SESSION['user_id'];

$statusCounts = get_ticket_stats($pdo, $userId, $isAdmin);

$openTickets = $statusCounts['open'];
$assignedTickets = $statusCounts['assigned'];
$inProgressTickets = $statusCounts['in_progress'];
$resolvedTickets = $statusCounts['resolved'];
$closedTickets = $statusCounts['closed'];
$totalTickets = array_sum($statusCounts);

$recentTickets = get_recent_tickets($pdo, $userId, $isAdmin, 5);

?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0 fw-bold tracking-tight">Dashboard</h2>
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

<div class="row g-4 mb-5">
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-2 tracking-wide">Total Tickets</h6>
                <h2 class="display-5 fw-bold mb-0 text-primary"><?= $totalTickets ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-2 tracking-wide">Open Tickets</h6>
                <h2 class="display-5 fw-bold mb-0 text-secondary"><?= $openTickets ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-2 tracking-wide">Assigned Tickets</h6>
                <h2 class="display-5 fw-bold mb-0 text-info"><?= $assignedTickets ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-2 tracking-wide">In Progress</h6>
                <h2 class="display-5 fw-bold mb-0 text-primary"><?= $inProgressTickets ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-2 tracking-wide">Resolved Tickets</h6>
                <h2 class="display-5 fw-bold mb-0 text-success"><?= $resolvedTickets ?></h2>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body d-flex flex-column justify-content-center text-center p-4">
                <h6 class="text-muted text-uppercase fw-semibold mb-2 tracking-wide">Closed Tickets</h6>
                <h2 class="display-5 fw-bold mb-0 text-dark"><?= $closedTickets ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0 fw-bold">Recent Tickets</h3>
    <a href="/tickets/index.php" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm">
        View All <i class="bi bi-arrow-right"></i>
    </a>
</div>

<div class="card shadow-sm border-0 rounded-4 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase text-secondary small fw-semibold">Ticket No</th>
                    <th class="py-3 text-uppercase text-secondary small fw-semibold">Subject</th>
                    <th class="py-3 text-uppercase text-secondary small fw-semibold">Priority</th>
                    <th class="py-3 text-uppercase text-secondary small fw-semibold">Status</th>
                    <th class="py-3 text-uppercase text-secondary small fw-semibold">Created</th>
                    <th class="text-end pe-4 py-3 text-uppercase text-secondary small fw-semibold">Action</th>
                </tr>
            </thead>
            <tbody class="border-top-0">
                <?php if (empty($recentTickets)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-3 opacity-50"></i>
                            <p class="mb-0 fw-medium">No recent tickets found.</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentTickets as $ticket): ?>
                        <tr>
                            <td class="ps-4 fw-medium text-primary">
                                <?= escape($ticket['ticket_no']) ?>
                            </td>
                            <td>
                                <?= escape($ticket['subject']) ?>
                            </td>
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
                                <a href="/tickets/view.php?id=<?= escape($ticket['id']) ?>" class="btn btn-sm btn-light text-primary border shadow-sm">
                                    View <i class="bi bi-chevron-right small"></i>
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
