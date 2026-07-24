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

$stmt->bindParam(':id', $id);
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
        && $ticket['created_by'] != $_SESSION['user_id']
) {
    flash_error("You are not authorized to access this ticket.");
    header("Location: index.php");
    exit();
}
$responseStmt = $pdo->prepare("
    SELECT
        r.id,
        r.message,
        r.created_at,
        u.name
    FROM responses r
    INNER JOIN users u
        ON u.id = r.user_id
    WHERE r.ticket_id = :ticket_id
    ORDER BY r.created_at
");

$responseStmt->bindParam(':ticket_id', $id);
$responseStmt->execute();
$responses = $responseStmt->fetchAll();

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

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>View Ticket</h2>
        <div>
            <a href="edit.php?id=<?= escape($ticket['id']) ?>" class="btn btn-primary">
                Edit
            </a>

            <?php if ($_SESSION['user_role'] === 'admin' && $ticket['status'] !== 'closed'): ?>
                <a
                        href="assign.php?id=<?= escape($ticket['id']) ?>"
                        class="btn btn-success"
                >
                    <?= $ticket['assigned_to'] ? 'Reassign' : 'Assign' ?>
                </a>
            <?php endif; ?>

            <?php if (!empty(get_allowed_status_transitions($ticket['status']))): ?>
                <a
                        href="update_status.php?id=<?= escape($ticket['id']) ?>"
                        class="btn btn-warning"
                >
                    Update Status
                </a>
            <?php endif; ?>

            <a href="index.php" class="btn btn-secondary">
                Back
            </a>
        </div>

    </div>

    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">
                <?= escape($ticket['ticket_no']) ?>
            </h5>
        </div>

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Subject</div>
                <div class="col-md-9">
                    <?= escape($ticket['subject']) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Requester</div>
                <div class="col-md-9">
                    <?= escape($ticket['requester_name']) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Email</div>
                <div class="col-md-9">
                    <?= escape($ticket['requester_email']) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Category</div>
                <div class="col-md-9">
                    <?= escape($ticket['category_name']) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Priority</div>

                <div class="col-md-9">
                    <span class="badge <?= get_priority_badge_class($ticket['priority']) ?>">
                        <?= escape(ucfirst($ticket['priority'])) ?>
                    </span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Status</div>

                <div class="col-md-9">
                    <span class="badge <?= get_status_badge_class($ticket['status']) ?>">
                        <?= escape(ucwords(str_replace('_', ' ', $ticket['status']))) ?>
                    </span>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Created By</div>

                <div class="col-md-9">
                    <?= escape($ticket['created_by_name']) ?>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Assigned To</div>

                <div class="col-md-9">
                    <?= $ticket['assigned_to_name']
                        ? escape($ticket['assigned_to_name'])
                        : 'Unassigned' ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-3 fw-bold">Description</div>

                <div class="col-md-9">
                    <?= nl2br(escape($ticket['description'])) ?>
                </div>
            </div>

        </div>

    </div>

    <div class="card mt-4">

        <div class="card-header">
            <h5 class="mb-0">
                Responses
            </h5>
        </div>

        <div class="card-body">
            <?php if (empty($responses)): ?>

                <p class="text-muted mb-0">
                    No responses yet.
                </p>

            <?php else: ?>
                <?php foreach ($responses as $response): ?>

                    <div class="border rounded p-3 mb-3">

                        <div class="d-flex justify-content-between">

                            <strong>
                                <?= escape($response['name']) ?>
                            </strong>

                            <small class="text-muted">
                                <?= escape($response['created_at']) ?>
                            </small>

                        </div>

                        <hr>

                        <p class="mb-0">
                            <?= nl2br(escape($response['message'])) ?>
                        </p>

                    </div>

                <?php endforeach; ?>
            <?php endif; ?>

        </div>

    </div>

    <?php if ($ticket['status'] !== 'closed'): ?>
    <div class="card mt-4">

        <div class="card-header">
            <h5 class="mb-0">
                Add Response
            </h5>
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= csrf_token() ?>"
                    >

                    <label for="message" class="form-label">
                        Response
                    </label>

                    <textarea
                            class="form-control <?= isset($errors['message']) ? 'is-invalid' : '' ?>"
                            id="message"
                            name="message"
                            rows="5"
                            required
                    ><?= escape($responseMessage) ?></textarea>

                    <?php if (isset($errors['message'])): ?>
                        <div class="invalid-feedback">
                            <?= escape($errors['message']) ?>
                        </div>
                    <?php endif; ?>

                </div>

                <button type="submit" class="btn btn-primary">
                    Add Response
                </button>

            </form>

        </div>

    </div>
    <?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>
