# User Management System (PHP CRUD)

A simple, lightweight **CRUD (Create, Read, Update, Delete)** application built with **Core PHP** and **MySQL**. This project demonstrates server-side logic, database interactions, and session management without using any frameworks.

## 🚀 Features
- **User Registration:** Securely add new users to the database.
- **Data Display:** View all registered users in a structured table.
- **Delete Functionality:** Remove users from the database with a single click.
- **Database Connection:** Uses `mysqli` for secure and efficient database communication.
- **Clean UI:** Basic styling for a better user experience.

## 🛠️ Tech Stack
- **Backend:** Core PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS
- **Server:** Apache (XAMPP / LAMP Stack)

## ⚙️ How to Run Locally

### 1. Clone the Repository
Download the project to your server directory (e.g., `/var/www/html/` for Linux or `htdocs` for XAMPP).
```bash
git clone [https://github.com/YOUR_USERNAME/php-crud-app.git](https://github.com/YOUR_USERNAME/php-crud-app.git)
```
## 2. Database Setup
- Open your MySQL client (Terminal or phpMyAdmin).

- Create the database and table using the following SQL commands:
```bash
SQL

CREATE DATABASE php_crud;

USE php_crud;

CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```
## 3. Configure Database Connection
- Open db.php and update the credentials if necessary:

PHP
```bash
$servername = "localhost";
$username = "root";       // Change if using a custom user (e.g., 'admin')
$password = "";           // Add password if set
$dbname = "php_crud";
```
## 4. Run the Project
- Open your browser and navigate to: http://localhost/php-crud-app/