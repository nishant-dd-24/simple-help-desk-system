# 🎫 Simple Help Desk Ticket System

A simple Help Desk Ticket System built using Core PHP and MySQL to demonstrate authentication, role-based access control, ticket management, and secure server-side web development without using a framework.

---

## 📑 Table of Contents

- [Application Modules](#-application-modules)
- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [Architecture](#-architecture)
- [Project Structure](#-project-structure)
- [Database](#-database)
- [Entity Relationship Diagram](#️-entity-relationship-diagram)
- [Ticket Lifecycle Workflow](#-ticket-lifecycle-workflow)
- [Installation](#️-installation)
- [Default Login Credentials](#-default-login-credentials)
- [Security Features](#-security-features)
- [Folder Overview](#-folder-overview)
- [Future Improvements](#-future-improvements)
- [License](#-license)

---

## 📸 Application Modules

- Login
- Dashboard
- Ticket Management
- User Management

---

## 📌 Features

### Authentication
- Login with email and password
- Logout with full session destruction
- Session-based authentication (`$_SESSION`)
- Password hashing with `password_hash()` / `password_verify()`
- Session ID regeneration on login (`session_regenerate_id`)
- CSRF token generation and verification on all forms

### Dashboard
- Ticket statistics by status (open, assigned, in progress, resolved, closed)
- Recent tickets table (latest 5)
- Role-based view: admins see all tickets, agents see only tickets assigned to them

### Ticket Management
- Create ticket (with requester details, category, priority, description)
- View ticket details and threaded responses
- Edit ticket (creator or admin only, disabled once closed)
- Assign ticket to an active agent (admin only)
- Update ticket status through defined transitions
- Add responses to a ticket (auto-moves ticket from `assigned` to `in_progress`)
- Ticket status history log for auditing changes

### User Management (Admin Only)
- Create users (admin or agent role)
- Edit users (name, email, password, role, status)
- View all users in a management table
- Activate / deactivate user accounts
- Prevent an admin from changing their own role
- Prevent an admin from deactivating their own account

---

## 🛠️ Technology Stack

| Layer            | Technology                     |
|-------------------|---------------------------------|
| Language           | PHP 8.4                        |
| Database           | MySQL 8.4                      |
| Database Access    | PDO (prepared statements)      |
| Frontend Framework | Bootstrap 5.3 (via CDN)        |
| Markup             | HTML5                          |
| Server             | Apache (XAMPP / LAMP)          |
| JavaScript         | None — server-side rendering only |

---

## 🏗️ Architecture

The application follows a modular procedural architecture.

Authentication, authorization, reusable helpers, database connectivity, and business logic are separated into dedicated modules while maintaining a simple request-response flow using Core PHP.

---

## 📁 Project Structure

```
simple-help-desk-system/
├── auth/
│   ├── login.php
│   └── logout.php
├── config/
│   └── db.php
├── dashboard/
│   └── index.php
├── includes/
│   ├── auth.php
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── tickets/
│   ├── index.php
│   ├── create.php
│   ├── view.php
│   ├── edit.php
│   ├── assign.php
│   └── update_status.php
├── users/
│   ├── index.php
│   ├── create.php
│   └── edit.php
├── database/
│   ├── database.sql
│   └── helpdesk-erd.png
├── assets/
│    └── images/
│         ├── favicon.ico
│         └── logo.png
├── .env.example
├── index.php
├── README.md
└── LICENSE
```

---

## 🗄️ Database

- The full database schema and seed data are provided in [`database/database.sql`](database/database.sql).
- An Entity-Relationship Diagram is included at `database/helpdesk-erd.png`.

The application is built around five relational tables designed in Third Normal Form (3NF):

| Table                | Purpose                                                   |
|-----------------------|------------------------------------------------------------|
| `users`               | Stores admin and agent accounts with hashed passwords     |
| `categories`          | Lookup table for ticket categories                        |
| `tickets`             | Core ticket records (subject, priority, status, assignment)|
| `responses`           | Threaded replies attached to a ticket                     |
| `ticket_status_log`   | Audit trail of every status change made to a ticket       |

Referential integrity is enforced with foreign keys, including `ON DELETE CASCADE` for responses/status logs tied to a ticket, and `ON DELETE SET NULL` for ticket assignments when an agent is removed.

---

## 🗂️ Entity Relationship Diagram

![ER Diagram](database/helpdesk-erd.png)

---

## 🔄 Ticket Lifecycle Workflow

```text
                 +---------+
                 |  Open   |
                 +---------+
                      |
                      v
                +-----------+
                | Assigned  |
                +-----------+
                      |
                      v
              +---------------+
              | In Progress   |
              +---------------+
                      |
                      v
                +-----------+
                | Resolved  |
                +-----------+
                 /         \
                /           \
               v             v
      +------------+    +----------+
      | Reopened   |    |  Closed  |
      +------------+    +----------+
             |
             v
      +-----------+
      | Assigned  |
      +-----------+
```

### Status Transitions

| Current Status | Allowed Next Status |
|----------------|---------------------|
| Open           | Assigned            |
| Assigned       | In Progress         |
| In Progress    | Resolved            |
| Resolved       | Closed, Reopened    |
| Reopened       | Assigned            |
| Closed         | *(Terminal State)*  |

---

## ⚙️ Installation

### 1. Clone the repository
```bash
git clone https://github.com/nishant-dd-24/simple-help-desk-system.git
cd simple-help-desk-system
```

### 2. Copy the environment file
```bash
cp .env.example .env
```

### 3. Configure your database credentials
Open `.env` and set the following values:
```
DB_HOST=localhost
DB_NAME=helpdesk
DB_USER=your_db_user
DB_PASSWORD=your_db_password
DB_CHARSET=utf8mb4
```

### 4. Import the database
Using the MySQL CLI:
```bash
mysql -u your_db_user -p < database/database.sql
```
Or import `database/database.sql` through phpMyAdmin.

### 5. Start Apache & MySQL
If you're using XAMPP/LAMP, start both services from the control panel or terminal:
```bash
sudo service apache2 start
sudo service mysql start
```

### 6. Open the application
Place the project inside your web root (e.g. `htdocs/`) and visit:
```
http://localhost/simple-help-desk/
```

You'll be redirected automatically to the login page if you are not authenticated.

---

## 🔑 Default Login Credentials

> The database seed file creates two default accounts.

**Admin:**
- Email: admin@helpdesk.local
- Password: password

**Agent:**
- Email: agent@helpdesk.local
- Password: password

---

## 🔐 Security Features

- **PDO prepared statements** for all database queries (no raw string concatenation of user input into SQL)
- **Password hashing** using PHP's `password_hash()` / `password_verify()`
- **Session ID regeneration** on successful login to prevent session fixation
- **CSRF protection** via a per-session token validated with `hash_equals()` on every form submission
- **Output escaping** using `htmlspecialchars()` on all user-supplied data rendered to the page
- **Input sanitization** (`trim()` + `strip_tags()`) applied to incoming form data
- **Role-based authorization** enforced server-side via `requireLogin()`, `requireAdmin()`, and `requireAgentOrAdmin()` guards
- **Ownership/assignment checks** — e.g. agents can only view or edit tickets they created or are assigned to
- **Secure session cookie settings** (`httponly`, `secure` on HTTPS, `samesite=Lax`)

---

## 📂 Folder Overview

- **`auth/`** — Login and logout entry points.
- **`config/`** — Loads environment variables and establishes the PDO database connection.
- **`dashboard/`** — Landing page after login showing ticket statistics and recent activity.
- **`includes/`** — Shared logic: authentication/authorization helpers, reusable functions (CSRF, flash messages, escaping), and the shared HTML header/footer.
- **`tickets/`** — All ticket-related pages: listing, creation, viewing, editing, assignment, and status updates.
- **`users/`** — Admin-only user management pages.
- **`database/`** — SQL schema/seed file and ER diagram.
- **`assets/`** — Static assets such as images/icons referenced by the layout.

---

## 🚀 Future Improvements

These are realistic, scoped extensions that would build on the current implementation:

- Email notifications when a ticket is created, assigned, or updated
- File attachments on tickets and responses
- Search and filtering on the ticket list (by status, priority, category, keyword)
- Pagination for the tickets and users tables
- Inline ticket comments/edit history beyond the current status log

---

## 📄 License

This project is licensed under the [MIT License](LICENSE).
