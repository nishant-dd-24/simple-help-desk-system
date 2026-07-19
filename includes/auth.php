<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        $_SESSION['redirect_to'] = $_SERVER['REQUEST_URI'];

        $_SESSION['flash_error'] = "Please log in to access this page.";
        
        header("Location: /auth/login.php");
        exit();
    }
}

function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        $_SESSION['flash_error'] = "Access denied. This page is restricted to administrators.";
        
        header("Location: /dashboard/index.php");
        exit();
    }
}

function requireAgentOrAdmin(): void {
    requireLogin();
    $allowedRoles = ['admin', 'agent'];
    if (!in_array($_SESSION['user_role'], $allowedRoles, true)) {
        $_SESSION['flash_error'] = "Access denied. Unauthorized system role.";
        header("Location: /dashboard/index.php");
        exit();
    }
}
