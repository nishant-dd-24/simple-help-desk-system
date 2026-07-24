<?php

require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAgentOrAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    flash_error('Invalid ticket ID.');
    header('Location: index.php');
    exit();
}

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

$newStatus = '';

$statuses = get_allowed_status_transitions($ticket['status']);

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

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h3 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-arrow-left-right text-warning me-2"></i> Update Status
                </h3>
            </div>

            <div class="card-body p-4">
                <div class="p-3 bg-light rounded-3 border mb-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase mb-1">Ticket Number</label>
                            <div class="fw-medium text-primary">#<?= escape($ticket['ticket_no']) ?></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small text-uppercase mb-1">Subject</label>
                            <div class="fw-medium text-dark"><?= escape($ticket['subject']) ?></div>
                        </div>
                        <div class="col-12 mt-3 pt-3 border-top">
                            <label class="form-label fw-semibold text-muted small text-uppercase mb-1">Current Status</label>
                            <div>
                                <span class="badge <?= get_status_badge_class($ticket['status']) ?> rounded-pill px-3 py-2">
                                    <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">

                    <div class="mb-4">
                        <label for="new_status" class="form-label fw-semibold">New Status</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-tags"></i></span>
                            <select id="new_status" name="new_status" class="form-select <?= isset($errors['new_status']) ? 'is-invalid' : '' ?>" required>
                                <option value="">Select Status</option>
                                <?php foreach ($statuses as $value => $label): ?>
                                    <option value="<?= escape($value) ?>" <?= $newStatus === $value ? 'selected' : '' ?>>
                                        <?= escape($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['new_status'])): ?>
                                <div class="invalid-feedback"><?= escape($errors['new_status']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="view.php?id=<?= escape($ticket['id']) ?>" class="btn btn-light fw-semibold">Cancel</a>
                        <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</div>

<?php require_once '../includes/footer.php'; ?>
