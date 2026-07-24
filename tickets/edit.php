<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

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
    && $ticket['created_by'] != $_SESSION['user_id']
) {
    flash_error("You are not authorized to edit this ticket.");
    header("Location: index.php");
    exit();
}

if ($ticket['status'] === 'closed') {
    flash_error('Closed tickets cannot be edited.');
    header("Location: view.php?id={$id}");
    exit();
}

$requesterName = $ticket['requester_name'];
$requesterEmail = $ticket['requester_email'];
$subject = $ticket['subject'];
$categoryId = $ticket['category_id'];
$priority = $ticket['priority'];
$description = $ticket['description'];

$errors = [];

$categories = get_categories($pdo);

$priorities = get_ticket_priorities();

if ($_SERVER['REQUEST_METHOD']==='POST') {

    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header("Location: edit.php?id={$id}");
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
        $stmt = $pdo->prepare("
        update tickets 
        set  
            requester_name = :requesterName, 
            requester_email = :requesterEmail, 
            subject = :subject, 
            category_id = :categoryId, 
            priority = :priority, 
            description = :description
        where id = :id
        ");
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':requesterName', $requesterName);
        $stmt->bindParam(':requesterEmail', $requesterEmail);
        $stmt->bindParam(':subject', $subject);
        $stmt->bindValue(':categoryId', (int) $categoryId, PDO::PARAM_INT);
        $stmt->bindParam(':priority', $priority);
        $stmt->bindParam(':description', $description);
        try {
            $stmt->execute();

            flash_success('Ticket updated successfully.');
            header("Location: view.php?id={$id}");
            exit();

        } catch (PDOException $e) {
            error_log($e->getMessage());
            flash_error('Unable to update ticket.');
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
                    <i class="bi bi-pencil-square text-primary me-2"></i> Edit Ticket
                </h3>
            </div>

            <div class="card-body p-4">
                <form method="POST">
                    <?php require '../includes/ticket_form.php'; ?>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="view.php?id=<?= escape($id) ?>" class="btn btn-light fw-semibold">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-semibold shadow-sm">
                            <i class="bi bi-save me-1"></i> Update Ticket
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
