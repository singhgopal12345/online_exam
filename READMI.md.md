# Automated Online Examination Portal with Question Shuffling

A lightweight, secure, and automated web-based examination system developed as an **MCA 3rd Semester Mini Project**. Built using **Core PHP (PDO)**, **MySQL**, and **Vanilla JavaScript**, the system prevents academic dishonesty through dual-layer randomization (question and option shuffling), server-side session locking, and client-side proctoring.

---

## Key Features

### Student Module
* **Dual-Layer Randomization:** Dynamically shuffles both the sequence of questions and the order of multiple-choice options (`A, B, C, D`) for every candidate using the Fisher-Yates shuffle algorithm.
* **Session-Locked Exam State:** Stores shuffled question sets and start timestamps in `$_SESSION`, preventing candidates from generating a new question paper or resetting the timer by refreshing the browser.
* **Live Countdown & Auto-Submit:** Real-time JavaScript timer synchronized with server-side elapsed time that automatically submits answers when the duration expires.
* **Anti-Cheating Proctoring:** Uses the browser `Page Visibility API` to detect tab-switching or window minimization (auto-submitting after 3 warnings) and disables right-click context menus.
* **Instant Automated Grading:** Evaluates submitted responses against the database immediately upon completion and displays scores on the student dashboard.

### Admin Module
* **Exam Management:** Create and configure examinations with custom titles, time durations (in minutes), and marks per question.
* **Question Bank Management:** Add multiple-choice questions with four options and designate the correct answer key for specific exams.
* **Result Monitoring:** View and track student performance across all conducted exams.

### Security Architecture
* **SQL Injection Prevention:** All database interactions use PHP Data Objects (`PDO`) with prepared statements.
* **Password Hashing:** User credentials are secured using `password_hash()` and `password_verify()` (Bcrypt).
* **XSS Protection:** User-generated content and exam text are sanitized using `htmlspecialchars()`.
* **Role-Based Access Control (RBAC):** Strict session validation separates `admin` and `student` routes.

---

## Tech Stack

* **Frontend:** HTML5, CSS3, Vanilla JavaScript (ES6+)
* **Backend:** Core PHP 8.x (PDO Extension)
* **Database:** MySQL / MariaDB
* **Server Environment:** XAMPP / WAMP / LAMP (Apache)

---

## Project Structure

```text
online_exam/
├── admin/                  # Admin dashboard, exam creation, and question management
├── assets/
│   ├── css/                # Stylesheets for responsive UI
│   └── js/                 # Countdown timer, auto-submit, and anti-cheating scripts
├── config/
│   └── db.php              # PDO database connection and session initialization
├── db_dump/                # MySQL database schema and initial seed data (.sql)
├── student/                # Student dashboard, shuffled exam interface, and grading logic
├── index.php               # Unified role-based login portal
├── logout.php              # Session termination script
└── README.md               # Project documentation
```

---

## Installation & Setup Guide

### 1. Prerequisites
Ensure you have **XAMPP**, **WAMP**, or **MAMP** installed with **Apache** and **MySQL** running.

### 2. Clone the Repository
Move into your local server's web root directory (`htdocs` for XAMPP) and clone the project:
```bash
cd /path/to/xampp/htdocs/
git clone https://github.com/singhgopal12345/online_exam.git
```

### 3. Import the Database
1. Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Create a new database named `exam_portal` (or match the database name configured in `config/db.php`).
3. Navigate to the **Import** tab, select the `.sql` file located inside the `db_dump/` folder, and click **Go**.

### 4. Configure Database Connection
Open `config/db.php` and verify that the credentials match your local MySQL environment:
```php
$host = 'localhost';
$dbname = 'exam_portal';
$username = 'root';
$password = '';
```

### 5. Run the Application
Open your browser and navigate to:
```text
http://localhost/online_exam/
```

---

## Default Credentials

*(Update these values if your `db_dump` uses custom seed credentials)*

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@exam.com` | `admin123` |
| **Student** | *Register via portal or check `users` table* | *User defined* |

---

## Future Enhancements
* Support for negative marking and varying difficulty levels per question.
* Exportable PDF/CSV scorecards and detailed question-by-question answer reviews.
* Bulk question upload via CSV/Excel templates for administrators.