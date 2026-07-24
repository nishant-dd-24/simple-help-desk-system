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
    return trim(strip_tags((string)$data));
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
        'open'        => 'bg-secondary',
        'assigned'    => 'bg-info text-dark',
        'in_progress' => 'bg-primary',
        'resolved'    => 'bg-success',
        'closed'      => 'bg-dark',
        'reopened'    => 'bg-warning text-dark',
        default       => 'bg-light text-dark'
    };
}

function get_priority_badge_class(string $priority): string {
    return match (strtolower($priority)) {
        'low'    => 'bg-light text-dark border',
        'medium' => 'bg-info text-dark',
        'high'   => 'bg-warning text-dark',
        'urgent' => 'bg-danger',
        default  => 'bg-light text-dark'
    };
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
