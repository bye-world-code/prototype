CREATE DATABASE IF NOT EXISTS blood_on_click;
USE blood_on_click;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'donor') NOT NULL DEFAULT 'donor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS donors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    full_name VARCHAR(120) NOT NULL,
    age INT NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    blood_group ENUM('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-') NOT NULL,
    contact_number VARCHAR(30) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    city VARCHAR(120) NOT NULL,
    last_donation_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Optional: create an admin account (update password as needed)
INSERT INTO users (full_name, email, password_hash, role)
VALUES ('Admin User', 'admin@bloodonclick.test', '$2y$12$OsV/sesqX1G9kB1tgcWRvOdt6Kk.Z0YFUexeatMLK7mRVYec7PnC.', 'admin');

INSERT INTO users (full_name, email, password_hash, role)
VALUES ('Test Donor', 'donor@bloodonclick.test', '$2y$12$6F4bKaqqPW.Dr.nmICFbTOHkn4Op2Aiq2HScCfqy4leh8sYgsk3Ie', 'donor');

SET @donor_user_id = LAST_INSERT_ID();
INSERT INTO donors (user_id, full_name, age, gender, blood_group, contact_number, email, city, last_donation_date)
VALUES (@donor_user_id, 'Test Donor', 25, 'Male', 'O+', '555-0101', 'donor@bloodonclick.test', 'Springfield', '2024-02-15');
