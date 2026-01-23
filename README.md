# Blood on Click

A PHP + MySQL web app for managing blood donors. It includes donor registration, login, admin donor management, and a donor search experience.

## Setup
1. Create a MySQL database and import the schema:
   ```sql
   source database.sql;
   ```
2. Update database credentials in `config.php` if needed.
3. Start the PHP server:
   ```bash
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000`.

## Admin Access
Create an admin user by running a SQL insert similar to the example in `database.sql` (generate a password hash with PHP's `password_hash`).
