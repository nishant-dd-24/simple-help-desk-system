<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

$subject = '';
$categoryId = '';
$description = '';
$requesterName = '';
$requesterEmail = '';
$priority = '';

$errors = [];

$categories = get_categories($pdo);

$priorities = get_ticket_priorities();

if ($_SERVER['REQUEST_METHOD']==='POST') {

    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header("Location: index.php");
        exit();
    }

    $subject = sanitize($_POST['subject']);
    $categoryId = sanitize($_POST['category_id']);
    $description = sanitize($_POST['description']);
    $requesterName = sanitize($_POST['requester_name']);
    $requesterEmail = sanitize($_POST['requester_email']);
    $priority = sanitize($_POST['priority']);

    $errors = validate_ticket_data(
        $requesterName,
        $requesterEmail,
        $subject,
        $categoryId,
        $priority,
        $description,
        $categories
    );

    if (empty($errors)) {
        $ticketNumber = generate_ticket_no();
        $stmt = $pdo->prepare("
        insert into tickets (ticket_no, requester_name, requester_email, subject, category_id, priority, description, created_by)
        values (:ticketNumber, :requesterName, :requesterEmail, :subject, :categoryId, :priority, :description, :createdBy)
        ");
        $stmt->bindParam(':ticketNumber', $ticketNumber);
        $stmt->bindParam(':requesterName', $requesterName);
        $stmt->bindParam(':requesterEmail', $requesterEmail);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindValue(':categoryId', (int) $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':createdBy', $_SESSION['user_id'], PDO::PARAM_INT);
        try {
            $pdo->beginTransaction();

            $stmt->execute();

            $ticketId = (int) $pdo->lastInsertId();

            $statusLogStmt = $pdo->prepare("
                insert into ticket_status_log (
                    ticket_id,
                    old_status,
                    new_status,
                    changed_by
                )
                values (
                    :ticketId,
                    null,
                    'open',
                    :changedBy
                )
            ");

            $statusLogStmt->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
            $statusLogStmt->bindParam(':changedBy', $_SESSION['user_id'], PDO::PARAM_INT);
            $statusLogStmt->execute();

            $pdo->commit();

            flash_success('Ticket has been created.');

            header('Location: index.php');
            exit();

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            flash_error('Unable to create ticket.');
        }
    }
}

require_once '../includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h3 class="mb-0 fw-bold d-flex align-items-center">
                    <i class="bi bi-plus-circle text-primary me-2"></i> Create Ticket
                </h3>
            </div>

            <div class="card-body p-4">
                <form method="POST">
                    <?php require '../includes/ticket_form.php'; ?>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="index.php" class="btn btn-light fw-semibold">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Create Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
