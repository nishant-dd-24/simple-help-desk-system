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

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-header">
                    <h3>Create Ticket</h3>
                </div>

                <div class="card-body">

                    <form method="POST">
                        <?php require '../includes/ticket_form.php'; ?>

                        <button type="submit" class="btn btn-primary">
                            Create Ticket
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
