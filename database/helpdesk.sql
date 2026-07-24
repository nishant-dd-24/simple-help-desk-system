-- =============================================================================
-- Simple Help Desk Ticket System - Database Schema Setup & Seed Data
-- Target Database: MySQL 8.4 (InnoDB Engine)
-- Character Set: utf8mb4 / Collation: utf8mb4_unicode_ci
-- =============================================================================

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS `helpdesk` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `helpdesk`;

-- Drop dependent tables before their referenced tables
DROP TABLE IF EXISTS `ticket_status_log`;
DROP TABLE IF EXISTS `responses`;
DROP TABLE IF EXISTS `tickets`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `users`;

-- =============================================================================
-- 1. Table: users
-- Purpose: Stores user accounts for Administrators and Support Agents (Staff).
-- Credentials: Passwords hashed via Bcrypt (60-character hash).
-- =============================================================================
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'agent') NOT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active' NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- 2. Table: categories
-- Purpose: Reference lookup table for ticket categorizations.
-- =============================================================================
CREATE TABLE `categories` (
    `id` INT AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- 3. Table: tickets
-- Purpose: Stores individual support tickets and status metadata.
-- Constraints:
--  - category_id: ON DELETE RESTRICT (prevent category removal if referenced)
--  - created_by: ON DELETE RESTRICT (prevent user deletion if they created a ticket)
--  - assigned_to: ON DELETE SET NULL (allow ticket reassignment if agent is deactivated)
-- =============================================================================
CREATE TABLE `tickets` (
    `id` INT AUTO_INCREMENT,
    `ticket_no` VARCHAR(20) NOT NULL,
    `subject` VARCHAR(150) NOT NULL,
    `description` TEXT NOT NULL,
    `requester_name` VARCHAR(100) NOT NULL,
    `requester_email` VARCHAR(150) NOT NULL,
    `category_id` INT NOT NULL,
    `priority` ENUM('low', 'medium', 'high', 'urgent') NOT NULL,
    `status` ENUM('open', 'assigned', 'in_progress', 'resolved', 'closed', 'reopened') DEFAULT 'open' NOT NULL,
    `assigned_to` INT DEFAULT NULL,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_tickets_no` (`ticket_no`),
    CONSTRAINT `fk_tickets_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_tickets_assigned` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_tickets_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- 4. Table: responses
-- Purpose: Stores threaded discussion replies per ticket.
-- Constraints:
--  - ticket_id: ON DELETE CASCADE (clean up responses if parent ticket is purged)
--  - user_id: ON DELETE RESTRICT (prevent active responder user deletion)
-- =============================================================================
CREATE TABLE `responses` (
    `id` INT AUTO_INCREMENT,
    `ticket_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `message` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_responses_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_responses_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- 5. Table: ticket_status_log
-- Purpose: Provides a permanent transactional audit log of ticket updates.
-- Constraints:
--  - ticket_id: ON DELETE CASCADE (clean up log entries if ticket is deleted)
--  - changed_by: ON DELETE RESTRICT (prevent deletion of log-referenced users)
-- =============================================================================
CREATE TABLE `ticket_status_log` (
    `id` INT AUTO_INCREMENT,
    `ticket_id` INT NOT NULL,
    `old_status` VARCHAR(20) DEFAULT NULL,
    `new_status` VARCHAR(20) NOT NULL,
    `changed_by` INT NOT NULL,
    `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_log_ticket` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_log_changed_by` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =============================================================================
-- SEED DATA & SYSTEM INITIALIZATION
-- =============================================================================

-- Seed 1: Categories
-- Pre-populates default helpdesk categories
INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Hardware Support'),
(2, 'Software Installation'),
(3, 'Network & WiFi'),
(4, 'Access & Credentials'),
(5, 'Email Services'),
(6, 'General Inquiry');

-- Seed 2: Users
-- Seeds default users for testing
-- Hashed passwords use standard Bcrypt (Blowfish) generated with PHP password_hash().
-- Plaintext credentials for testing:
--  - admin@helpdesk.local / password
--  - agent@helpdesk.local / password
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`) VALUES
(1, 'System Administrator', 'admin@helpdesk.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active'),
(2, 'Support Agent One', 'agent@helpdesk.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active');

-- Seed 3: Ticket (Initial Sample Ticket for Milestone testing)
-- Logged by Admin (User 1), assigned to Agent One (User 2)
INSERT INTO `tickets` (`id`, `ticket_no`, `subject`, `description`, `requester_name`, `requester_email`, `category_id`, `priority`, `status`, `assigned_to`, `created_by`) VALUES
(1, 'TCK-0001', 'Unable to Access Local Intranet Site', 'I receive a 403 Forbidden error whenever I attempt to connect to the internal wiki page. Other public sites work fine.', 'Jane Customer', 'jane.doe@company.com', 3, 'high', 'assigned', 2, 1);

-- Seed 4: Threaded Conversation
-- Seed response by Agent One (User 2)
INSERT INTO `responses` (`id`, `ticket_id`, `user_id`, `message`) VALUES
(1, 1, 2, 'Hi Jane, I am reviewing your connection. Please verify if you are connected to the corporate VPN or if you are physically connected to the office LAN.');

-- Seed 5: Status Log History
-- Record initialization and assignment
INSERT INTO `ticket_status_log` (`id`, `ticket_id`, `old_status`, `new_status`, `changed_by`) VALUES
(1, 1, NULL, 'open', 1),
(2, 1, 'open', 'assigned', 1);
