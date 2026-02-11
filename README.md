# Login / Register Form

PHP login and registration with email (welcome + forgot password). Uses MySQL/MariaDB and Gmail SMTP.

## Setup

1. **Database** – Create database and table (run in phpMyAdmin SQL tab):

```sql
CREATE DATABASE IF NOT EXISTS form_db DEFAULT CHARACTER SET utf8mb4 DEFAULT COLLATE utf8mb4_unicode_ci;
USE form_db;
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  reset_token VARCHAR(64) NULL,
  reset_expires DATETIME NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_email (email),
  INDEX idx_reset (reset_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

2. **Config** – Copy `config.example.php` to `config.php` and set your database and Gmail App Password.

3. **Run** – Open `http://localhost/form/` in your browser.
