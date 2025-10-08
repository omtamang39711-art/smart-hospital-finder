<?php
// File: smart-hospital/migrations/seed.sql

-- Insert default admin user
INSERT INTO users (name, email, phone, password_hash, role) VALUES 
('Admin User', 'admin@example.com', '+61400000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Demo Patient', 'demo@example.com', '+61400000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'patient');

-- Insert services
INSERT INTO services (name) VALUES 
('Emergency'),
('General Consultation'),
('Vaccination'),
('Cardiology'),
('Neurology'),
('Orthopedics'),
('Pediatrics'),
('Surgery');

-- Insert sample hospitals
INSERT INTO hospitals (name, license_no, address, city, state, postcode, lat, lng, phone, email, capacity_total, capacity_emergency) VALUES 
('Sydney Hospital', 'SH001', 'Macquarie St, Sydney', 'Sydney', 'NSW', '2000', -33.8688, 151.2093, '+61293827111', 'contact@sydneyhospital.nsw.gov.au', 400, 50),
('Royal Prince Alfred Hospital', 'RPA001', 'Missenden Rd, Camperdown', 'Camperdown', 'NSW', '2050', -33.8886, 151.1873, '+61295156111', 'contact@rpa.health.nsw.gov.au', 600, 80),
('St Vincent\'s Hospital', 'SV001', '390 Victoria St, Darlinghurst', 'Darlinghurst', 'NSW', '2010', -33.8796, 151.2169, '+61283821111', 'contact@svhs.org.au', 350, 45),
('Westmead Hospital', 'WH001', 'Cnr Hawkesbury & Darcy Rds, Westmead', 'Westmead', 'NSW', '2145', -33.8067, 150.9884, '+61288905555', 'contact@wslhd.health.nsw.gov.au', 800, 100);

-- Link hospitals with services
INSERT INTO hospital_services (hospital_id, service_id) VALUES 
(1, 1), (1, 2), (1, 3), (1, 4),
(2, 1), (2, 2), (2, 4), (2, 5), (2, 8),
(3, 1), (3, 2), (3, 3), (3, 4), (3, 6),
(4, 1), (4, 2), (4, 5), (4, 7), (4, 8);

-- Insert initial wait times
INSERT INTO wait_times (hospital_id, minutes) VALUES 
(1, 15),
(2, 45),
(3, 25),
(4, 60);

-- Insert sample appointments
INSERT INTO appointments (patient_id, hospital_id, service_id, start_at, end_at, status) VALUES 
(2, 1, 2, '2025-01-15 10:00:00', '2025-01-15 10:30:00', 'confirmed'),
(2, 3, 3, '2025-01-20 14:30:00', '2025-01-20 15:00:00', 'confirmed'),
(2, 1, 2, '2025-01-05 09:00:00', '2025-01-05 09:30:00', 'completed');
