<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function escape(mixed $value): string {
    if ($value === null) {
        return '';
    }
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function sanitize(mixed $data): string {
    if ($data === null) {
        return '';
    }
    return trim((string)$data);
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf(mixed $token): bool {
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], (string)$token);
}

function flash_success(?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash_success'] = $message;
        return null;
    }
    if (isset($_SESSION['flash_success'])) {
        $msg = $_SESSION['flash_success'];
        unset($_SESSION['flash_success']);
        return $msg;
    }
    return null;
}

function flash_error(?string $message = null): ?string {
    if ($message !== null) {
        $_SESSION['flash_error'] = $message;
        return null;
    }
    if (isset($_SESSION['flash_error'])) {
        $msg = $_SESSION['flash_error'];
        unset($_SESSION['flash_error']);
        return $msg;
    }
    return null;
}

function generate_ticket_no(): string {
    return 'TCK-' . strtoupper(bin2hex(random_bytes(6)));
}

function get_status_badge_class(string $status): string {
    return match (strtolower($status)) {
        'open'        => 'bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle',
        'assigned'    => 'bg-info bg-opacity-10 text-info-emphasis border border-info-subtle',
        'in_progress' => 'bg-primary bg-opacity-10 text-primary border border-primary-subtle',
        'resolved'    => 'bg-success bg-opacity-10 text-success border border-success-subtle',
        'closed'      => 'bg-dark bg-opacity-10 text-dark border border-dark-subtle',
        'reopened'    => 'bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle',
        default       => 'bg-light text-dark border border-light-subtle'
    };
}

function get_priority_badge_class(string $priority): string {
    return match (strtolower($priority)) {
        'low'    => 'bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle',
        'medium' => 'bg-info bg-opacity-10 text-info-emphasis border border-info-subtle',
        'high'   => 'bg-warning bg-opacity-10 text-warning-emphasis border border-warning-subtle',
        'urgent' => 'bg-danger bg-opacity-10 text-danger border border-danger-subtle',
        default  => 'bg-light text-dark border border-light-subtle'
    };
}

function get_ticket_priorities(): array {
    return [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'urgent' => 'Urgent',
    ];
}

function get_categories(PDO $pdo): array {
    return $pdo->query("
        select id, name
        from categories
        order by name
    ")->fetchAll();
}

function validate_ticket_data(
    string $requesterName,
    string $requesterEmail,
    string $subject,
    mixed $categoryId,
    string $priority,
    string $description,
    array $categories
): array {
    $errors = [];

    if (empty($requesterName)) {
        $errors['requester_name'] = 'Requester name is required.';
    } elseif (mb_strlen($requesterName) > 100) {
        $errors['requester_name'] = 'Requester name must not exceed 100 characters.';
    }

    if (empty($requesterEmail)) {
        $errors['requester_email'] = 'Requester email is required.';
    } elseif (strlen($requesterEmail) > 150) {
        $errors['requester_email'] = 'Requester email must not exceed 150 characters.';
    } elseif (!filter_var($requesterEmail, FILTER_VALIDATE_EMAIL)) {
        $errors['requester_email'] = 'Invalid email format.';
    }

    if (empty($subject)) {
        $errors['subject'] = 'Subject is required.';
    } elseif (mb_strlen($subject) < 5) {
        $errors['subject'] = 'Subject must be at least 5 characters long.';
    } elseif (mb_strlen($subject) > 150) {
        $errors['subject'] = 'Subject must not exceed 150 characters.';
    }

    $validatedCategoryId = filter_var(
        $categoryId,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    $categoryIds = array_map('intval', array_column($categories, 'id'));

    if ($validatedCategoryId === false || !in_array($validatedCategoryId, $categoryIds, true)) {
        $errors['category_id'] = 'Please select a valid category.';
    }

    if (!array_key_exists($priority, get_ticket_priorities())) {
        $errors['priority'] = 'Please select a valid priority.';
    }

    if (empty($description)) {
        $errors['description'] = 'Description is required.';
    } elseif (strlen($description) > 65535) {
        $errors['description'] = 'Description must not exceed 65,535 bytes.';
    }

    return $errors;
}

function validate_user_details(string $name, string $email): array {
    $errors = [];

    if (empty($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors['name'] = 'Name must not exceed 100 characters.';
    }

    if (empty($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (strlen($email) > 150) {
        $errors['email'] = 'Email must not exceed 150 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    return $errors;
}

function validate_password(string $password, bool $required): ?string {
    if ($password === '') {
        return $required ? 'Password is required.' : null;
    }

    if (mb_strlen($password) < 8) {
        return 'Password must be at least 8 characters long.';
    }

    if (mb_strlen($password) > 255) {
        return 'Password must not exceed 255 characters.';
    }

    return null;
}

function get_allowed_status_transitions(string $status): array {
    return match ($status) {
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
        default => [],
    };
}


function update_ticket_status(
    PDO $pdo,
    int $ticketId,
    string $newStatus,
    int $changedBy
): void {

    $stmt = $pdo->prepare("
        SELECT status
        FROM tickets
        WHERE id = :ticketId
    ");

    $stmt->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
    $stmt->execute();

    $oldStatus = $stmt->fetchColumn();

    if ($oldStatus === false) {
        throw new RuntimeException('Ticket not found.');
    }

    if ($oldStatus === $newStatus) {
        return;
    }

    $stmt = $pdo->prepare("
        update tickets
        set
            status = :newStatus,
            updated_at = CURRENT_TIMESTAMP
        where id = :ticketId
    ");

    $stmt->bindParam(':newStatus', $newStatus);
    $stmt->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
    $stmt->execute();

    $stmt = $pdo->prepare("
        INSERT INTO ticket_status_log (
            ticket_id,
            old_status,
            new_status,
            changed_by
        )
        VALUES (
            :ticketId,
            :oldStatus,
            :newStatus,
            :changedBy
        )
    ");

    $stmt->bindParam(':ticketId', $ticketId, PDO::PARAM_INT);
    $stmt->bindParam(':oldStatus', $oldStatus);
    $stmt->bindParam(':newStatus', $newStatus);
    $stmt->bindParam(':changedBy', $changedBy, PDO::PARAM_INT);
    $stmt->execute();
}

function get_ticket_stats(PDO $pdo, int $userId, bool $isAdmin): array {
    $whereClause = '';
    $params = [];
    if (!$isAdmin) {
        $whereClause = 'WHERE assigned_to = :assignedUserId OR created_by = :createdUserId';
        $params[':assignedUserId'] = $userId;
        $params[':createdUserId'] = $userId;
    }
    $stmt = $pdo->prepare("SELECT status, COUNT(*) AS total FROM tickets {$whereClause} GROUP BY status");
    foreach ($params as $param => $value) {
        $stmt->bindValue($param, $value, PDO::PARAM_INT);
    }
    $stmt->execute();
    $statusCounts = array_fill_keys(['open', 'assigned', 'in_progress', 'resolved', 'closed', 'reopened'], 0);
    while ($row = $stmt->fetch()) {
        $statusCounts[$row['status']] = (int) $row['total'];
    }
    return $statusCounts;
}

function get_recent_tickets(PDO $pdo, int $userId, bool $isAdmin, int $limit = 5): array {
    $whereClause = '';
    $params = [];
    if (!$isAdmin) {
        $whereClause = 'WHERE assigned_to = :assignedUserId OR created_by = :createdUserId';
        $params[':assignedUserId'] = $userId;
        $params[':createdUserId'] = $userId;
    }
    $stmt = $pdo->prepare("
        SELECT id, ticket_no, subject, status, priority, created_at
        FROM tickets
        {$whereClause}
        ORDER BY created_at DESC
        LIMIT :limit
    ");
    foreach ($params as $param => $value) {
        $stmt->bindValue($param, $value, PDO::PARAM_INT);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_ticket_by_id(PDO $pdo, int $id) {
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
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch();
}

function get_ticket_responses(PDO $pdo, int $ticketId): array {
    $stmt = $pdo->prepare("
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
    $stmt->bindValue(':ticket_id', $ticketId, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}
