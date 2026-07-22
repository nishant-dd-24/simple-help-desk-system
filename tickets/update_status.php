<?php

require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAgentOrAdmin();

if (!isset($_GET['id'])) {
header('Location: index.php');
exit();
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("
    select 
        t.*,
        c.name as category_name,
        assigned.name as assigned_to_name,
        created.name as created_by_name
    from tickets t
    inner join categories c on c.id = t.category_id
    inner join users created on created.id = t.created_by
    left join users assigned on assigned.id = t.assigned_to
    where t.id = :id
");

$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$ticket = $stmt->fetch();

if (!$ticket) {
    flash_error("Ticket not found.");
    header("Location: index.php");
    exit();
}

if (
    $_SESSION['user_role'] !== 'admin'
    && $ticket['assigned_to'] != $_SESSION['user_id']
) {
    flash_error("You are not authorized to update this ticket's status.");
    header("Location: index.php");
    exit();
}

if ($ticket['status'] === 'closed') {
    flash_error('Closed tickets cannot be updated.');
    header("Location: view.php?id={$id}");
    exit();
}

$allowedTransitions = [
    'open' => [
        'assigned' => 'Assigned',
    ],

    'assigned' => [
        'in_progress' => 'In Progress',
    ],

    'in_progress' => [
        'resolved' => 'Resolved',
    ],

    'resolved' => [
        'closed' => 'Closed',
        'reopened' => 'Reopened',
    ],

    'reopened' => [
        'assigned' => 'Assigned',
    ],
];

$newStatus = '';

$statuses = $allowedTransitions[$ticket['status']] ?? [];

if (empty($statuses)) {
    flash_error('No status transitions are available.');
    header("Location: view.php?id={$id}");
    exit();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header("Location: update_status.php?id={$id}");
        exit();
    }
    $newStatus = sanitize($_POST['new_status']);
    if (!array_key_exists($newStatus, $statuses)) {
        $errors['new_status'] = 'Invalid status selected.';
    }
    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            update_ticket_status(
                $pdo,
                $id,
                $newStatus,
                $_SESSION['user_id']
            );

            $pdo->commit();

            flash_success('Ticket status updated successfully.');

            header("Location: view.php?id={$id}");
            exit();

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            flash_error('Unable to update ticket status.');

            header("Location: update_status.php?id={$id}");
            exit();
        }

    }
}

?>

<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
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

                <div class="card-header">
                    <h3>Update Ticket Status</h3>
                </div>

                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            Ticket Number
                        </label>

                        <div>
                            <?= escape($ticket['ticket_no']) ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Subject
                        </label>

                        <div>
                            <?= escape($ticket['subject']) ?>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            Current Status
                        </label>

                        <div>
                            <span class="badge <?= get_status_badge_class($ticket['status']) ?>">
                                <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>
                            </span>
                        </div>
                    </div>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= csrf_token() ?>"
                        >

                        <div class="mb-3">

                            <label
                                for="new_status"
                                class="form-label"
                            >
                                New Status
                            </label>

                            <select
                                id="new_status"
                                name="new_status"
                                class="form-select <?= isset($errors['new_status']) ? 'is-invalid' : '' ?>"
                                required
                            >

                                <option value="">
                                    Select Status
                                </option>

                                <?php foreach ($statuses as $value => $label): ?>

                                    <option
                                        value="<?= escape($value) ?>"
                                        <?= $newStatus === $value ? 'selected' : '' ?>
                                    >
                                        <?= escape($label) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <?php if (isset($errors['new_status'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['new_status']) ?>
                                </div>
                            <?php endif; ?>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a
                                href="view.php?id=<?= escape($ticket['id']) ?>"
                                class="btn btn-secondary"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >
                                Update Status
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
