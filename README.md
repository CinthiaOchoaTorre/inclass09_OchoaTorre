# Employee Management System — PHP + MySQL CRUD

A full-stack CRUD (Create, Read, Update, Delete) web application built with **PHP** and **MySQL**, deployed on a remote Linux server via SSH. This project demonstrates secure, production-style data handling — from database schema design through prepared-statement queries to sanitized HTML output.

---

## Overview

This application manages employee records — name, job title, salary, hire date, and department — through a set of dedicated PHP pages that each perform one clear operation against a MySQL database. It was built as an end-to-end exercise in connecting a browser-facing form to a real, remote relational database safely.

**Live flow:** HTML form → PHP validation → MySQL prepared statement → sanitized HTML response

---

## Key Features

- 🔐 **Secure by default** — every INSERT/UPDATE/DELETE uses `mysqli` prepared statements with `bind_param()`, eliminating SQL injection risk
- 🧼 **Output sanitization** — all user-supplied data is escaped with `htmlspecialchars()` before being rendered back to the page
- 🗂️ **Full CRUD coverage** — dedicated pages for each operation, plus a combined "professional demo" page showing the entire form → PHP → MySQL pipeline in one place
- 📊 **Relational schema design** — normalized data types (`DECIMAL` for currency, `DATE` for dates, `AUTO_INCREMENT PRIMARY KEY` for unique IDs)
- 🌐 **Remote deployment** — developed and tested live on a university Linux server over SSH, not locally

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8 (`mysqli` extension) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3 |
| Server Access | SSH, remote Linux server |
| Dev Environment | VS Code (Remote-SSH extension) |
| Version Control | Git |



## Database Schema

```sql
CREATE TABLE employees (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    job VARCHAR(50) NOT NULL,
    salary DECIMAL(10,2) NOT NULL,
    hire_date DATE NOT NULL,
    department_id INT NOT NULL,
    department_name VARCHAR(50) NOT NULL
);
```

**Design decisions:**
- `DECIMAL(10,2)` instead of `FLOAT` for salary — avoids floating-point rounding errors in currency math
- `AUTO_INCREMENT PRIMARY KEY` — guarantees every row has a unique identifier without manual tracking
- `NOT NULL` constraints on required business fields to protect data integrity from the start

---

## Security Practices Applied

```php
// Every write operation follows this pattern:
$stmt = $conn->prepare("INSERT INTO employees (name, job, salary) VALUES (?, ?, ?)");
$stmt->bind_param("ssd", $name, $job, $salary);
$stmt->execute();
```

- No raw string interpolation into SQL queries anywhere in the CRUD pages
- All dynamic output passed through `htmlspecialchars()` before rendering
- Every `UPDATE`/`DELETE` scoped with a `WHERE id = ?` bound parameter — no unscoped writes

---

## What I Learned

- Writing and debugging SQL: filtering, sorting, joins, and aggregate functions (`COUNT`, `AVG`, `MAX`, `GROUP BY`/`HAVING`)
- Secure PHP database programming with `mysqli` prepared statements
- Remote server workflows — SSH access, file permissions, and deploying directly to a live `public_html` environment
- Debugging real server errors (404s, 500s, "No database selected") by reading error output literally instead of guessing
- Git fundamentals — staging, committing in logical stages, and reviewing project history

---

## Author

**Cinthia Ochoa Torre**
