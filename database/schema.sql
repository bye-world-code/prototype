CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    contact VARCHAR(50) NOT NULL,
    location VARCHAR(100) NOT NULL,
    role ENUM('admin','donor','seeker','bloodbank') NOT NULL,
    status ENUM('active','deactivated') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE donor_profile (
    donor_id INT PRIMARY KEY,
    blood_group VARCHAR(5) NOT NULL,
    last_donation_date DATE NULL,
    CONSTRAINT fk_donor_user FOREIGN KEY (donor_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE seeker_profile (
    seeker_id INT PRIMARY KEY,
    notes TEXT NULL,
    address_details TEXT NULL,
    CONSTRAINT fk_seeker_user FOREIGN KEY (seeker_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE bloodbank_profile (
    bank_id INT PRIMARY KEY,
    bank_name VARCHAR(150) NOT NULL,
    address VARCHAR(255) NOT NULL,
    operating_hours VARCHAR(100) NULL,
    CONSTRAINT fk_bank_user FOREIGN KEY (bank_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE blood_stock (
    stock_id INT AUTO_INCREMENT PRIMARY KEY,
    bank_id INT NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_bank_group (bank_id, blood_group),
    CONSTRAINT fk_stock_bank FOREIGN KEY (bank_id) REFERENCES bloodbank_profile(bank_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    seeker_id INT NOT NULL,
    target_id INT NOT NULL,
    target_type ENUM('donor','bloodbank') NOT NULL,
    blood_group VARCHAR(5) NOT NULL,
    units_needed INT NOT NULL,
    urgency ENUM('normal','urgent') NOT NULL,
    message TEXT NULL,
    status ENUM('pending','accepted','rejected','fulfilled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_request_seeker FOREIGN KEY (seeker_id) REFERENCES seeker_profile(seeker_id) ON DELETE CASCADE,
    CONSTRAINT fk_request_target FOREIGN KEY (target_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE assessments (
    assessment_id INT AUTO_INCREMENT PRIMARY KEY,
    donor_id INT NOT NULL,
    admin_id INT NOT NULL,
    assessment_date DATE NOT NULL,
    health_metrics TEXT NOT NULL,
    result VARCHAR(100) NOT NULL,
    CONSTRAINT fk_assessment_donor FOREIGN KEY (donor_id) REFERENCES donor_profile(donor_id) ON DELETE CASCADE,
    CONSTRAINT fk_assessment_admin FOREIGN KEY (admin_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    type ENUM('stock_alert','request_update','general') NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    request_id INT NULL,
    CONSTRAINT fk_notification_sender FOREIGN KEY (sender_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_notification_receiver FOREIGN KEY (receiver_id) REFERENCES users(user_id) ON DELETE CASCADE,
    CONSTRAINT fk_notification_request FOREIGN KEY (request_id) REFERENCES requests(request_id) ON DELETE SET NULL
) ENGINE=InnoDB;
