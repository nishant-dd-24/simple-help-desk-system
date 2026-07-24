<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Help Desk Ticket System</title>
    <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="d-flex flex-column min-vh-100 bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= isLoggedIn() ? '/dashboard/index.php' : '/auth/login.php' ?>">
            <img src="/assets/images/logo.png" alt="Help Desk Logo" width="40" height="40" class="me-3 rounded">
            <span class="fw-bold tracking-tight">Help Desk</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (isLoggedIn()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/dashboard/') !== false ? 'active fw-semibold' : '' ?>" href="/dashboard/index.php">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/tickets/') !== false ? 'active fw-semibold' : '' ?>" href="/tickets/index.php">
                        <i class="bi bi-ticket-detailed me-1"></i> Tickets
                    </a>
                </li>
                <?php endif; ?>
                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= strpos($_SERVER['REQUEST_URI'], '/users/') !== false ? 'active fw-semibold' : '' ?>" href="/users/index.php">
                        <i class="bi bi-people me-1"></i> Users
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-light-50 text-white opacity-75 small">
                        <i class="bi bi-person-circle me-1"></i> <?= escape($_SESSION['user_name'] ?? ucfirst($_SESSION['user_role'])) ?>
                    </span>
                    <a href="/auth/logout.php" class="btn btn-outline-light btn-sm px-3">
                        Logout <i class="bi bi-box-arrow-right ms-1"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container my-5 flex-grow-1">
