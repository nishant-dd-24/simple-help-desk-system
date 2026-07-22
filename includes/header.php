<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Simple Help Desk Ticket System</title>
    <link
        rel="icon"
        type="image/x-icon"
        href="/assets/images/favicon.ico"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <a
            class="navbar-brand d-flex align-items-center"
            href="<?= isLoggedIn() ? '/dashboard/index.php' : '/auth/login.php' ?>"
        >

            <img
                src="/assets/images/logo.png"
                alt="Help Desk Logo"
                width="72"
                height="72"
                class="me-2"
            >

        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarNav"
        >

            <ul class="navbar-nav me-auto">
                <?php if (isLoggedIn()): ?>
                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="/dashboard/index.php"
                    >
                        Dashboard
                    </a>

                </li>
                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="/tickets/index.php"
                    >
                        Tickets
                    </a>

                </li>
                <?php endif; ?>
                <?php if (
                    isset($_SESSION['user_role'])
                    && $_SESSION['user_role'] === 'admin'
                ): ?>

                    <li class="nav-item">

                        <a
                            class="nav-link"
                            href="/users/index.php"
                        >
                            Users
                        </a>

                    </li>

                <?php endif; ?>
            </ul>
            <?php if (isset($_SESSION['user_id'])): ?>

                <div class="d-flex align-items-center gap-3">

                    <span class="text-light">

                        <?= escape(ucfirst($_SESSION['user_role'])) ?>

                    </span>

                    <a
                        href="/auth/logout.php"
                        class="btn btn-outline-light btn-sm"
                    >
                        Logout
                    </a>

                </div>

            <?php endif; ?>
        </div>

    </div>

</nav>

<main class="container mt-4">
