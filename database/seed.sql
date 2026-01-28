INSERT INTO users (name, email, password_hash, contact, location, role, status, created_at) VALUES
('Admin User', 'admin@boc.com', '$2y$12$91eH7WWwPAReZO2HVMSAm.oGAI9dXKJBz8WvuGqfiyo1lEKme3GOy', '012-1111111', 'Central City', 'admin', 'active', NOW()),
('City Blood Bank', 'bank@boc.com', '$2y$12$hJe.DCilOAPmsMwLdOBXW.q0lIXawgdHgnpFAp9nUV2puMifpkisq', '012-2222222', 'Central City', 'bloodbank', 'active', NOW()),
('John Donor', 'donor@boc.com', '$2y$12$n3WMOXASmyY26mF6VOKoTec7ieUocY2tmWZhV/DRsXz3Kx2GgFyeK', '012-3333333', 'Central City', 'donor', 'active', NOW()),
('Sara Seeker', 'seeker@boc.com', '$2y$12$HxtNdTRTBdsL92gyC9i/ieTU9fxMAq2tfo6cfMfvduwFCh1dC1cJq', '012-4444444', 'Central City', 'seeker', 'active', NOW());

INSERT INTO bloodbank_profile (bank_id, bank_name, address, operating_hours) VALUES
(2, 'City Blood Bank', '123 Main Street, Central City', '9 AM - 6 PM');

INSERT INTO donor_profile (donor_id, blood_group, last_donation_date) VALUES
(3, 'O+', '2024-06-01');

INSERT INTO seeker_profile (seeker_id, notes, address_details) VALUES
(4, 'Needs blood for scheduled surgery', '456 Elm Street, Central City');

INSERT INTO blood_stock (bank_id, blood_group, quantity, last_updated) VALUES
(2, 'O+', 5, NOW()),
(2, 'A+', 3, NOW());
