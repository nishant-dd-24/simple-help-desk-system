<?php

require_once '../config/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

requireAdmin();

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

if ($ticket['status'] === 'closed') {
    flash_error('Closed tickets cannot be reassigned.');
    header("Location: view.php?id={$id}");
    exit();
}

$stmt = $pdo->prepare("
        select
            id,
            name
        from users
        where role = 'agent'
        and status = 'active'
        order by name;
");

$stmt->execute();
$users = $stmt->fetchAll();

$errors = [];
$agentId = $ticket['assigned_to'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!check_csrf($_POST['csrf_token'] ?? null)) {
        flash_error('Invalid CSRF token.');
        header("Location: assign.php?id={$id}");
        exit();
    }

    $agentId = (int) $_POST['agent_id'];

    if ($agentId == $ticket['assigned_to']) {
        flash_success('Ticket is already assigned to that agent.');
        header("Location: view.php?id={$id}");
        exit();
    }

    if ($agentId <= 0) {
        $errors['agent_id'] = 'Please select an agent.';
    }
    else {
        $stmt = $pdo->prepare("
            select id
            from users
            where id = :id
              and role = 'agent'
              and status = 'active'
        ");
        $stmt->bindParam(':id', $agentId, PDO::PARAM_INT);
        $stmt->execute();

        if (!$stmt->fetch()) {
            $errors['agent_id'] = 'Invalid agent selected.';
        }
    }



    if (empty($errors)) {

        try {

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("
                update tickets
                set
                    assigned_to = :agentId,
                    updated_at = CURRENT_TIMESTAMP
                where id = :ticketId
            ");

            $stmt->bindParam(':agentId', $agentId, PDO::PARAM_INT);
            $stmt->bindParam(':ticketId', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($ticket['status'] === 'open' || $ticket['status'] === 'reopened') {
                update_ticket_status(
                    $pdo,
                    $id,
                    'assigned',
                    $_SESSION['user_id']
                );
            }

            $pdo->commit();
            flash_success('Ticket assigned successfully.');
            header("Location: view.php?id={$id}");
            exit();

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log($e->getMessage());
            flash_error('Unable to assign ticket.');
            header("Location: assign.php?id={$id}");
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
                    <h3>Assign Ticket</h3>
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

                    <form method="POST">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= csrf_token() ?>"
                        >

                        <div class="mb-3">

                            <label
                                for="agent_id"
                                class="form-label"
                            >
                                Support Agent
                            </label>

                            <select
                                id="agent_id"
                                name="agent_id"
                                class="form-select <?= isset($errors['agent_id']) ? 'is-invalid' : '' ?>"
                                required
                            >
                                <option value="">
                                    Select Agent
                                </option>

                                <?php foreach ($users as $user): ?>

                                    <option
                                        value="<?= escape($user['id']) ?>"
                                        <?= $agentId == $user['id'] ? 'selected' : '' ?>
                                    >
                                        <?= escape($user['name']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <?php if (isset($errors['agent_id'])): ?>
                                <div class="invalid-feedback">
                                    <?= escape($errors['agent_id']) ?>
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
                                Assign Ticket
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
