# Blood on Click

A PHP/MySQL web application for donor registration, search, and admin management.

## Setup
1. Create the database and table using `schema.sql`.
2. Update database credentials in `config.php` if needed.
3. Run the app with PHP's built-in server:
   ```bash
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000`.

## Admin account
Create an admin row in the `donors` table with `role = 'admin'` and a valid `password_hash`.
You can generate a hash with:
```php
<?php echo password_hash('Admin@123', PASSWORD_DEFAULT); ?>
```
