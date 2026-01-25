# Blood on Click

A PHP + MySQL web app for managing blood donors. It includes donor registration, login, admin donor management, and a donor search experience.

## Setup
1. Create a MySQL database and import the schema:
   ```sql
   source database.sql;
   ```
   This loads sample admin + donor accounts for testing.
2. Update database credentials in `config.php` if needed.
3. Start the PHP server from the repository root:
   ```bash
   php -S localhost:8000
   ```
4. Visit `http://localhost:8000`.

## Run Locally (full walkthrough)
1. Install PHP 8+ and MySQL.
2. Clone the repository:
   ```bash
   git clone <your-repo-url>
   cd blood-on-click
   ```
3. Create and import the database schema:
   ```bash
   mysql -u root -p < database.sql
   ```
4. Update `config.php` with your MySQL username/password if they differ from defaults.
5. Start the PHP server:
   ```bash
   php -S localhost:8000
   ```
6. Open `http://localhost:8000` in your browser.

## View on GitHub
1. Create a GitHub repository.
2. Push your local repo:
   ```bash
   git remote add origin <your-repo-url>
   git add .
   git commit -m "Initial Blood on Click app"
   git push -u origin main
   ```
3. View the project at `https://github.com/<your-username>/<your-repo>`.

## Admin Access
Use the seeded accounts below (loaded when you import `database.sql`):

| Role  | Email                    | Password   |
|-------|--------------------------|------------|
| Admin | admin@bloodonclick.test  | Admin123!  |
| Donor | donor@bloodonclick.test  | Donor123!  |
