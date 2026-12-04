# PHP CRUD API using PDO - Student Records API

Name: BANUA, WELBERT
Section: BSIT2 - AIBR1
Course: IT 110 - Web Systems and Technologies

## Overview
A REST-style API built with PHP and PDO that stores student records in a
MySQL/MariaDB database and supports Create, Read, Update, and Delete
operations using JSON.

## Requirements
- PHP 8.0 or newer with the pdo_mysql extension
- XAMPP (Apache and MySQL)
- VS Code, and curl or Postman for testing

## Project Structure
student-api/
├── api/students.php          (CRUD endpoint)
├── config/database.php       (PDO connection)
├── import_students.php       (one-time importer for students_25.json)
├── students_25.json          (25 student records)
├── screenshots/              (test evidence)
└── README.md

## How to Run
1. Start Apache and MySQL in the XAMPP Control Panel.
2. In phpMyAdmin, create the database student_api and the students table.
3. Import the data once:
   C:\xampp\php\php.exe import_students.php
4. Start the server:
   C:\xampp\php\php.exe -S 127.0.0.1:8000
5. Open in a browser:
   http://127.0.0.1:8000/api/students.php

## Endpoints
| Operation | Method | URL |
|-----------|--------|-----|
| Create    | POST   | /api/students.php |
| Read all  | GET    | /api/students.php |
| Read one  | GET    | /api/students.php?id=1 |
| Update    | PUT    | /api/students.php?id=1 |
| Delete    | DELETE | /api/students.php?id=1 |

## HTTP Status Codes Used
- 200 OK: request succeeded (GET, PUT, DELETE)
- 201 Created: student created (POST)
- 204 No Content: CORS preflight (OPTIONS)
- 400 Bad Request: malformed JSON or invalid id
- 404 Not Found: student does not exist
- 405 Method Not Allowed: unsupported HTTP method
- 422 Unprocessable Content: validation failed
- 500 Internal Server Error: database failure

## Validation Rules
- first_name and last_name: required, maximum 80 characters
- middle_initial: one character or empty
- program: BSIT, BSIS, or BSCS
- year_level: integer from 1 to 4

## Security Practices
- PDO prepared statements are used for all user-supplied values.
- All fields are validated on the server.
- Database errors are logged privately and never exposed to the client.
- The importer refuses to run if the table already has data, which
  prevents duplicate records.

## Testing Evidence
Screenshots of each test are in the screenshots folder: GET all, GET one,
POST (201), PUT (200), DELETE (200), repeated DELETE (404), empty
first_name (422), program BSBA (422), year_level 5 (422), and malformed
JSON (400).

## Why Prepared Statements?
Prepared statements send the SQL text and the values separately, so user
input is never treated as SQL code. This prevents SQL injection attacks.