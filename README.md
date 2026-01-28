# Blood on Click

Blood on Click is a role-based blood donation management system built with PHP (PDO), MySQL, HTML, CSS, and JavaScript. It supports Admin, Blood Bank, Donor, and Blood Seeker workflows with secure authentication, role-based access control, and CSRF protection.

## Features
- Role-based dashboards with access control
- Donor assessments and user management for Admin
- Blood stock management and request handling for Blood Banks
- Search and notification flow for Donors
- Search, request creation, and tracking for Seekers
- Prepared statements, password hashing, and CSRF tokens

## Requirements
- PHP 8.x
- MySQL 8.x
- Web server (Apache/Nginx)

## Setup
1. **Create database**
   ```sql
   CREATE DATABASE blood_on_click;
   ```

2. **Import schema and seed data**
   ```bash
   mysql -u root -p blood_on_click < database/schema.sql
   mysql -u root -p blood_on_click < database/seed.sql
   ```

3. **Configure database credentials**
   Update `/config/config.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'blood_on_click');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

4. **Run the application**
   Point your web server document root to the project folder or use PHP built-in server:
   ```bash
   php -S localhost:8000 -t /path/to/project
   ```

5. **Login with seed accounts**

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@boc.com | Admin@123 |
| Blood Bank | bank@boc.com | Bank@123 |
| Donor | donor@boc.com | Donor@123 |
| Seeker | seeker@boc.com | Seeker@123 |

## Notes
- Location search is approximate and based on matching text (e.g., same city/area).
- Ensure the `bloodbank_profile` and `donor_profile` are created for those users before sending requests.
- All POST forms include CSRF tokens for security.
