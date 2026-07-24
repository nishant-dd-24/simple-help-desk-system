-- =============================================================================
-- Seed Data Script — Simple Help Desk Ticket System
-- Target Database: MySQL 8.4
-- Generates: 3 admins, 10 agents, 100 tickets
--
-- Assumes the schema from database/helpdesk.sql has already been created.
-- This script clears existing users/tickets/responses/status-log data and
-- replaces it with a larger seeded dataset for testing and demos.
--
-- All seeded accounts share the same password: "password"
-- (same bcrypt hash used in the original schema's seed data)
-- =============================================================================

USE `helpdesk`;

-- -----------------------------------------------------------------------------
-- 1. Clear existing data (categories are left untouched)
-- -----------------------------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;

TRUNCATE TABLE `ticket_status_log`;
TRUNCATE TABLE `responses`;
TRUNCATE TABLE `tickets`;
TRUNCATE TABLE `users`;

SET FOREIGN_KEY_CHECKS = 1;

-- -----------------------------------------------------------------------------
-- 2. Users: 3 Admins (ids 1-3) + 10 Agents (ids 4-13)
-- Password hash below corresponds to the plaintext password: password
-- -----------------------------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `status`) VALUES
(1,  'Admin One',   'admin1@helpdesk.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active'),
(2,  'Admin Two',   'admin2@helpdesk.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active'),
(3,  'Admin Three', 'admin3@helpdesk.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active'),

(4,  'Agent One',    'agent1@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(5,  'Agent Two',    'agent2@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(6,  'Agent Three',  'agent3@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(7,  'Agent Four',   'agent4@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(8,  'Agent Five',   'agent5@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(9,  'Agent Six',    'agent6@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(10, 'Agent Seven',  'agent7@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(11, 'Agent Eight',  'agent8@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(12, 'Agent Nine',   'agent9@helpdesk.local',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active'),
(13, 'Agent Ten',    'agent10@helpdesk.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'agent', 'active');

-- -----------------------------------------------------------------------------
-- 3. Tickets: 100 records, generated with a recursive CTE
--    - ticket_no matches functions.php's generate_ticket_no():
--      'TCK-' . strtoupper(bin2hex(random_bytes(6)))
--      -> HEX(RANDOM_BYTES(6)) in MySQL returns the same 12-char uppercase hex
--    - category_id cycles through the 6 existing categories
--    - priority cycles through low/medium/high/urgent
--    - status cycles through the six ticket statuses
--    - tickets with status 'open' are left unassigned (assigned_to = NULL)
--    - all other tickets are assigned to one of the 10 seeded agents
--    - created_by cycles through the 3 seeded admins
-- -----------------------------------------------------------------------------
INSERT INTO `tickets` (
    `ticket_no`,
    `subject`,
    `description`,
    `requester_name`,
    `requester_email`,
    `category_id`,
    `priority`,
    `status`,
    `assigned_to`,
    `created_by`
)
WITH RECURSIVE seq AS (
    SELECT 1 AS n
    UNION ALL
    SELECT n + 1 FROM seq WHERE n < 100
)
SELECT
    CONCAT('TCK-', HEX(RANDOM_BYTES(6))) AS ticket_no,
    CONCAT(
        ELT(1 + (n % 6),
            'Hardware not working',
            'Software installation failing',
            'Cannot connect to network',
            'Password reset needed',
            'Email not syncing',
            'General support request'
        ),
        ' (#', n, ')'
    ) AS subject,
    CONCAT(
        'This is an auto-generated seed ticket (#', n, ') created for testing purposes. ',
        'The requester has described an issue that needs review and follow-up by the support team.'
    ) AS description,
    CONCAT('Requester ', n) AS requester_name,
    CONCAT('requester', n, '@example.com') AS requester_email,
    1 + (n % 6) AS category_id,
    ELT(1 + (n % 4), 'low', 'medium', 'high', 'urgent') AS priority,
    ELT(1 + (n % 6), 'open', 'assigned', 'in_progress', 'resolved', 'closed', 'reopened') AS status,
    CASE WHEN n % 6 = 0 THEN NULL ELSE 4 + (n % 10) END AS assigned_to,
    1 + (n % 3) AS created_by
FROM seq;

-- -----------------------------------------------------------------------------
-- 4. Status log: complete lifecycle history ending at each ticket's final status
-- -----------------------------------------------------------------------------
INSERT INTO `ticket_status_log` (`ticket_id`, `old_status`, `new_status`, `changed_by`)
SELECT
    `id`,
    NULL,
    'open',
    `created_by`
FROM `tickets`;

INSERT INTO `ticket_status_log` (`ticket_id`, `old_status`, `new_status`, `changed_by`)
SELECT
    `id`,
    'open',
    'assigned',
    `created_by`
FROM `tickets`
WHERE `status` IN ('assigned', 'in_progress', 'resolved', 'closed', 'reopened');

INSERT INTO `ticket_status_log` (`ticket_id`, `old_status`, `new_status`, `changed_by`)
SELECT
    `id`,
    'assigned',
    'in_progress',
    `assigned_to`
FROM `tickets`
WHERE `status` IN ('in_progress', 'resolved', 'closed', 'reopened');

INSERT INTO `ticket_status_log` (`ticket_id`, `old_status`, `new_status`, `changed_by`)
SELECT
    `id`,
    'in_progress',
    'resolved',
    `assigned_to`
FROM `tickets`
WHERE `status` IN ('resolved', 'closed', 'reopened');

INSERT INTO `ticket_status_log` (`ticket_id`, `old_status`, `new_status`, `changed_by`)
SELECT
    `id`,
    'resolved',
    'closed',
    `assigned_to`
FROM `tickets`
WHERE `status` = 'closed';

INSERT INTO `ticket_status_log` (`ticket_id`, `old_status`, `new_status`, `changed_by`)
SELECT
    `id`,
    'resolved',
    'reopened',
    `assigned_to`
FROM `tickets`
WHERE `status` = 'reopened';

-- -----------------------------------------------------------------------------
-- Done. Result: 3 admins, 10 agents, 100 tickets, 338 status-log entries.
-- =============================================================================
