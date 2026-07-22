<?php

require_once '../config/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

requireLogin();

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

$categories = $pdo->query("
        select id, name
        from categories
        order by name
        ")
    ->fetchAll();

$priorities = [
    'low' => 'Low',
    'medium' => 'Medium',
    'high' => 'High',
    'urgent' => 'Urgent',
];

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

    if(empty($requesterName)) {
        $errors['requester_name'] = "Requester name is required.";
    }
    if(empty($requesterEmail)) {
        $errors['requester_email'] = "Requester email is required.";
    }
    elseif (!filter_var($requesterEmail, FILTER_VALIDATE_EMAIL)) {
        $errors['requester_email'] = "Invalid email format.";
    }
    if(empty($subject)) {
        $errors['subject'] = "Subject is required.";
    }
    elseif(strlen($subject) < 5) {
        $errors['subject'] = "Subject must be at least 5 characters long.";
    }
    if(empty($categoryId)) {
        $errors['category_id'] = "Please select a category.";
    }
    if(empty($priority)) {
        $errors['priority'] = "Please select a priority.";
    }
    if(empty($description)) {
        $errors['description'] = "Description is required.";
    }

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
        $stmt->bindParam(':categoryId', $categoryId);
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

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="card">
                <div class="card-header">
                    <h3>Edit Ticket</h3>
                </div>

                <div class="card-body">

                    <form method="POST">
                        <div class="mb-3">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= csrf_token() ?>"
                            >

                            <label for="requester_name" class="form-label">
                                Requester Name
                            </label>

                            <input
                                type="text"
                                class="form-control <?= isset($errors['requester_name']) ? 'is-invalid' : '' ?>"
                                id="requester_name"
                                name="requester_name"
                                value="<?= escape($requesterName) ?>"
                                required
                            >

                            <?php if (isset($errors['requester_name'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['requester_name']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="requester_email" class="form-label">
                                Requester Email
                            </label>

                            <input
                                type="email"
                                class="form-control <?= isset($errors['requester_email']) ? 'is-invalid' : '' ?>"
                                id="requester_email"
                                name="requester_email"
                                value="<?= escape($requesterEmail) ?>"
                                required
                            >

                            <?php if (isset($errors['requester_email'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['requester_email']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">
                                Subject
                            </label>

                            <input
                                type="text"
                                class="form-control <?= isset($errors['subject']) ? 'is-invalid' : '' ?>"
                                id="subject"
                                name="subject"
                                value="<?= escape($subject) ?>"
                                required
                            >

                            <?php if (isset($errors['subject'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['subject']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">
                                Category
                            </label>

                            <select
                                class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>"
                                id="category_id"
                                name="category_id"
                                required
                            >
                                <option value="">Select Category</option>

                                <?php foreach ($categories as $category): ?>
                                    <option
                                        value="<?= $category['id'] ?>"
                                        <?= $categoryId == $category['id'] ? 'selected' : '' ?>
                                    >
                                        <?= escape($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                            <?php if (isset($errors['category_id'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['category_id']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="priority" class="form-label">
                                Priority
                            </label>

                            <select
                                class="form-select <?= isset($errors['priority']) ? 'is-invalid' : '' ?>"
                                id="priority"
                                name="priority"
                                required
                            >
                                <option value="">Select Priority</option>

                                <?php foreach ($priorities as $value => $label): ?>
                                    <option
                                        value="<?= $value ?>"
                                        <?= $priority === $value ? 'selected' : '' ?>
                                    >
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <?php if (isset($errors['priority'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['priority']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                Description
                            </label>

                            <textarea
                                class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                                id="description"
                                name="description"
                                rows="6"
                                required
                            ><?= escape($description) ?></textarea>
                            <?php if (isset($errors['description'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['description']) ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Update Ticket
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

