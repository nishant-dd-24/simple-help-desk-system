<?php

require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireLogin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    flash_error('Invalid ticket ID.');
    header('Location: index.php');
    exit();
}

$ticket = get_ticket_by_id($pdo, $id);

if (!$ticket) {
    flash_error("Ticket not found.");
    header("Location: index.php");
    exit();
}
if (
        $_SESSION['user_role'] !== 'admin'
        && $ticket['assigned_to'] != $_SESSION['user_id']
        && $ticket['created_by'] != $_SESSION['user_id']
) {
    flash_error("You are not authorized to access this ticket.");
    header("Location: index.php");
    exit();
}
$responses = get_ticket_responses($pdo, $id);

$responseMessage = '';

$errors = [];


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header("Location: view.php?id={$ticket['id']}");
        exit();
    }
    $responseMessage = sanitize($_POST['message']);

    if (empty($responseMessage)) {
        $errors['message'] = 'Response is required.';
    } elseif (strlen($responseMessage) > 65535) {
        $errors['message'] = 'Response must not exceed 65,535 bytes.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();
            $insertResponseStmt = $pdo->prepare("
                INSERT INTO responses (
                    ticket_id,
                    user_id,
                    message
                )
                VALUES (
                    :ticketId,
                    :userId,
                    :message
                )
            ");
            $insertResponseStmt->bindParam(':ticketId', $ticket['id']);
            $insertResponseStmt->bindParam(':userId', $_SESSION['user_id'], PDO::PARAM_INT);
            $insertResponseStmt->bindParam(':message', $responseMessage);
            $insertResponseStmt->execute();

            if ($ticket['status'] === 'assigned') {
                update_ticket_status(
                    $pdo,
                    $ticket['id'],
                    'in_progress',
                    $_SESSION['user_id']
                );
            }

            $pdo->commit();
            flash_success('Response added successfully.');
            header("Location: view.php?id={$ticket['id']}");
            exit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($e->getMessage());
            flash_error('An error occurred while adding the response.');
            header("Location: view.php?id={$ticket['id']}");
            exit();
        }
    }
}
?>
<?php require_once '../includes/header.php'; ?>

<div class="container mt-4">
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
            <h2 class="mb-0 fw-bold tracking-tight">Ticket Details</h2>
            <div class="d-flex gap-2 flex-wrap">
                <a href="edit.php?id=<?= escape($ticket['id']) ?>" class="btn btn-outline-primary btn-sm fw-semibold shadow-sm">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>

                <?php if ($_SESSION['user_role'] === 'admin' && $ticket['status'] !== 'closed'): ?>
                    <a href="assign.php?id=<?= escape($ticket['id']) ?>" class="btn btn-outline-success btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-person-plus me-1"></i> <?= $ticket['assigned_to'] ? 'Reassign' : 'Assign' ?>
                    </a>
                <?php endif; ?>

                <?php if (!empty(get_allowed_status_transitions($ticket['status']))): ?>
                    <a href="update_status.php?id=<?= escape($ticket['id']) ?>" class="btn btn-outline-warning btn-sm fw-semibold shadow-sm">
                        <i class="bi bi-arrow-left-right me-1"></i> Update Status
                    </a>
                <?php endif; ?>

                <a href="index.php" class="btn btn-outline-secondary btn-sm fw-semibold shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Back
                </a>
            </div>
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
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold d-flex align-items-center text-primary fs-4">
                        <i class="bi bi-ticket-detailed me-2"></i> #<?= escape($ticket['ticket_no']) ?>
                    </h5>
                    <span class="badge <?= get_status_badge_class($ticket['status']) ?> rounded-pill px-3 py-2">
                        <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>
                    </span>
                </div>
            </div>

            <div class="card-body p-4">
                <h4 class="fw-bold mb-4 pb-3 border-bottom"><?= escape($ticket['subject']) ?></h4>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <h6 class="fw-bold text-muted text-uppercase small mb-3">Requester Information</h6>
                            <div class="d-flex align-items-start mb-2">
                                <i class="bi bi-person text-secondary me-2 mt-1"></i>
                                <div>
                                    <div class="fw-semibold"><?= escape($ticket['requester_name']) ?></div>
                                    <div class="text-muted small"><?= escape($ticket['requester_email']) ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 border h-100">
                            <h6 class="fw-bold text-muted text-uppercase small mb-3">Ticket Details</h6>
                            <div class="row g-2 small">
                                <div class="col-5 fw-semibold text-muted">Category:</div>
                                <div class="col-7 fw-medium"><?= escape($ticket['category_name']) ?></div>
                                
                                <div class="col-5 fw-semibold text-muted">Priority:</div>
                                <div class="col-7">
                                    <span class="badge <?= get_priority_badge_class($ticket['priority']) ?> rounded-pill">
                                        <?= escape(ucfirst($ticket['priority'])) ?>
                                    </span>
                                </div>
                                
                                <div class="col-5 fw-semibold text-muted">Created By:</div>
                                <div class="col-7 fw-medium"><?= escape($ticket['created_by_name']) ?></div>
                                
                                <div class="col-5 fw-semibold text-muted">Assigned To:</div>
                                <div class="col-7 fw-medium text-primary">
                                    <?= $ticket['assigned_to_name'] ? escape($ticket['assigned_to_name']) : '<span class="text-muted fst-italic">Unassigned</span>' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-muted text-uppercase small mb-2">Description</h6>
                <div class="p-4 bg-light rounded-3 border">
                    <p class="mb-0" style="white-space: pre-wrap; font-size: 0.95rem;"><?= escape($ticket['description']) ?></p>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-chat-square-text text-primary me-2"></i> Responses
                </h5>
            </div>

            <div class="card-body p-4">
                <?php if (empty($responses)): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-chat-square-dotted fs-1 d-block mb-3 opacity-50"></i>
                        <p class="mb-0 fw-medium">No responses yet.</p>
                    </div>
                <?php else: ?>
                    <div class="vstack gap-3">
                        <?php foreach ($responses as $response): ?>
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                    <div class="fw-bold text-dark d-flex align-items-center">
                                        <i class="bi bi-person-circle text-secondary me-2"></i>
                                        <?= escape($response['name']) ?>
                                    </div>
                                    <div class="text-muted small">
                                        <i class="bi bi-clock me-1"></i><?= escape(date('M j, Y g:i A', strtotime($response['created_at']))) ?>
                                    </div>
                                </div>
                                <p class="mb-0 text-dark" style="white-space: pre-wrap; font-size: 0.95rem;"><?= escape($response['message']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($ticket['status'] !== 'closed'): ?>
        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-reply text-primary me-2"></i> Add Response
                </h5>
            </div>

            <div class="card-body p-4">
                <form method="POST">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    <div class="mb-3">
                        <label for="message" class="form-label visually-hidden">Response</label>
                        <textarea class="form-control bg-light <?= isset($errors['message']) ? 'is-invalid' : '' ?>" id="message" name="message" rows="4" placeholder="Type your response here..." required><?= escape($responseMessage) ?></textarea>
                        <?php if (isset($errors['message'])): ?>
                            <div class="invalid-feedback"><?= escape($errors['message']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary fw-semibold shadow-sm px-4">
                            <i class="bi bi-send me-1"></i> Post Response
                        </button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
