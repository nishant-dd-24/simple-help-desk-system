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

    <div class="mb-4">

        <h2>Dashboard</h2>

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

    </div>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Total Tickets
                    </h5>

                    <h2>
                        <?= $totalTickets ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Open Tickets
                    </h5>

                    <h2>
                        <?= $openTickets ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Assigned Tickets
                    </h5>

                    <h2>
                        <?= $assignedTickets ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        In Progress
                    </h5>

                    <h2>
                        <?= $inProgressTickets ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Resolved Tickets
                    </h5>

                    <h2>
                        <?= $resolvedTickets ?>
                    </h2>

                </div>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card text-center">

                <div class="card-body">

                    <h5 class="card-title">
                        Closed Tickets
                    </h5>

                    <h2>
                        <?= $closedTickets ?>
                    </h2>

                </div>

            </div>

        </div>

    </div>

    <div class="mt-5">

        <h3 class="mb-3">
            Recent Tickets
        </h3>

    </div>

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead class="table-dark">

            <tr>

                <th>Ticket No</th>

                <th>Subject</th>

                <th>Priority</th>

                <th>Status</th>

                <th>Created</th>

                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            <?php if (empty($recentTickets)): ?>

                <tr>

                    <td colspan="6" class="text-center">

                        No tickets found.

                    </td>

                </tr>

            <?php else: ?>

            <?php foreach ($recentTickets as $ticket): ?>

                <tr>

                    <td>
                        <?= escape($ticket['ticket_no']) ?>
                    </td>

                    <td>
                        <?= escape($ticket['subject']) ?>
                    </td>

                    <td>

                        <span class="badge <?= get_priority_badge_class($ticket['priority']) ?>">

                            <?= escape(ucfirst($ticket['priority'])) ?>

                        </span>

                    </td>

                    <td>

                        <span class="badge <?= get_status_badge_class($ticket['status']) ?>">

                            <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>

                        </span>

                    </td>

                    <td>
                        <?= escape($ticket['created_at']) ?>
                    </td>

                    <td>

                        <a
                            href="/tickets/view.php?id=<?= escape($ticket['id']) ?>"
                            class="btn btn-sm btn-outline-primary"
                        >
                            View
                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>

    </div>



    <?php require_once '../includes/footer.php'; ?>
