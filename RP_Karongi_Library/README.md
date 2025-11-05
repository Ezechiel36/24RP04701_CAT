# Karongi Library

A simple PHP + MySQL Library Management web app with registration, login, books listing, admin CRUD, and borrowing system. UI built with Bootstrap 5.

## Requirements
- XAMPP (Apache + MySQL)
- PHP 8+

## Setup
1. Copy this folder to `c:/xampp/htdocs/Karongi Library` (already done).
2. Start Apache and MySQL in XAMPP.
3. Create DB schema:
   - Open phpMyAdmin or MySQL client
   - Run the SQL in `sql/schema.sql`
4. Configure DB connection:
   - Edit `includes/config.php` if your MySQL user/password differ.
5. Optional: create an admin user:
   ```sql
   INSERT INTO users (username,email,student_id,password_hash,role,created_at)
   VALUES ('Admin','admin@example.com','A0001', '$2y$10$6DTe5x8GQmukmSTlH4nPGe3tA6I0b6H9m9Gi4G9xIh1lS3oX6rboi', 'admin', NOW());
   -- password is: admin123
   ```
6. Visit `http://localhost/Karongi%20Library/` in your browser.

## Pages
- Home: `/index.php`
- Register: `/register.php`
- Login: `/login.php`
- Books list + Borrow: `/books.php`
- Dashboard + Returns: `/dashboard.php`
- Admin Books CRUD: `/admin/books.php`

## Security/Validation
- Prepared statements (PDO) everywhere.
- Password hashing with `password_hash`/`password_verify`.
- Bootstrap front-end validation + PHP backend checks.

## Notes
- Borrowing updates availability and creates a record. Returning flips availability back.
