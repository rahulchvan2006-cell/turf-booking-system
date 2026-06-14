-- ============================================
-- MULTI-SPORT TURF BOOKING SYSTEM
-- Database: turf_booking_system
-- ============================================

CREATE DATABASE IF NOT EXISTS turf_booking_system;
USE turf_booking_system;

-- ============================================
-- 1. ADMIN TABLE
-- Stores administrator credentials
-- ============================================
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- 2. USERS TABLE
-- Stores registered user information
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- 3. TURF TABLE
-- Stores turf details and pricing
-- ============================================
CREATE TABLE IF NOT EXISTS turf (
    turf_id INT AUTO_INCREMENT PRIMARY KEY,
    turf_name VARCHAR(100) NOT NULL,
    location VARCHAR(200) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    sport_type VARCHAR(50) DEFAULT 'Multi-Sport',
    description TEXT,
    image_url VARCHAR(255) DEFAULT NULL,
    is_available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- 4. BOOKING TABLE
-- Stores booking information
-- Relationships: USERS 1:M BOOKING, TURF 1:M BOOKING
-- ============================================
CREATE TABLE IF NOT EXISTS booking (
    booking_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    turf_id INT NOT NULL,
    booking_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    booking_status ENUM('Pending', 'Confirmed', 'Cancelled', 'Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (turf_id) REFERENCES turf(turf_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- 5. PAYMENT TABLE
-- Stores payment details
-- Relationship: BOOKING 1:1 PAYMENT
-- ============================================
CREATE TABLE IF NOT EXISTS payment (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    payment_method ENUM('UPI', 'Card', 'Cash') NOT NULL,
    payment_status ENUM('Pending', 'Completed', 'Failed') DEFAULT 'Pending',
    amount DECIMAL(10, 2) NOT NULL,
    transaction_id VARCHAR(100) DEFAULT NULL,
    paid_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES booking(booking_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- 6. REVIEWS TABLE
-- Stores customer feedback
-- Relationships: USERS 1:M REVIEWS, TURF 1:M REVIEWS
-- ============================================
CREATE TABLE IF NOT EXISTS reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    turf_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (turf_id) REFERENCES turf(turf_id) ON DELETE CASCADE
) ENGINE=InnoDB;


-- ============================================
-- SAMPLE DATA
-- ============================================

-- Admin (password: admin123)
INSERT INTO admin (username, password) VALUES
('admin', 'admin123');

-- Sample Users (passwords stored as plain text for demo)
INSERT INTO users (full_name, email, phone, password) VALUES
('Rahul Chavan G', 'rahul@example.com', '9876543210', 'pass123'),
('Rakshith Gowda G', 'rakshith@example.com', '9876543211', 'pass123'),
('Reshik M', 'reshik@example.com', '9876543212', 'pass123'),
('Rishi P', 'rishi@example.com', '9876543213', 'pass123');

-- Sample Turfs
INSERT INTO turf (turf_name, location, price, sport_type, description) VALUES
('Green Arena', 'MG Road, Mysuru', 1200.00, 'Football', 'Premium 5-a-side football turf with floodlights and synthetic grass. Perfect for evening matches.'),
('Thunder Court', 'Vijayanagar, Mysuru', 800.00, 'Cricket', 'Professional cricket pitch with bowling machines and practice nets. Ideal for weekend games.'),
('Smash Zone', 'Gokulam, Mysuru', 600.00, 'Badminton', 'Indoor badminton court with wooden flooring and professional lighting. Great for competitive play.'),
('Goal Post Arena', 'Hebbal, Mysuru', 1500.00, 'Football', 'Full-size 7-a-side football ground with international-grade turf and night lighting.'),
('Ace Sports Hub', 'Kuvempunagar, Mysuru', 1000.00, 'Multi-Sport', 'Multi-sport facility supporting football, cricket, and volleyball with premium amenities.'),
('Rally Ground', 'Saraswathipuram, Mysuru', 700.00, 'Tennis', 'Clay tennis court with high-quality surface, net equipment, and spectator seating.');

-- Sample Bookings
INSERT INTO booking (user_id, turf_id, booking_date, start_time, end_time, total_amount, booking_status) VALUES
(1, 1, '2025-06-15', '18:00:00', '19:00:00', 1200.00, 'Confirmed'),
(2, 3, '2025-06-16', '10:00:00', '11:00:00', 600.00, 'Confirmed'),
(3, 2, '2025-06-17', '16:00:00', '18:00:00', 1600.00, 'Pending');

-- Sample Payments
INSERT INTO payment (booking_id, payment_method, payment_status, amount, transaction_id) VALUES
(1, 'UPI', 'Completed', 1200.00, 'TXN20250615001'),
(2, 'Card', 'Completed', 600.00, 'TXN20250616002');

-- Sample Reviews
INSERT INTO reviews (user_id, turf_id, rating, review_text) VALUES
(1, 1, 5, 'Excellent turf! Great lighting and well-maintained grass. Will definitely come back.'),
(2, 3, 4, 'Good badminton court. Flooring quality is top-notch. Slightly expensive though.'),
(3, 2, 5, 'Best cricket pitch in Mysuru. Bowling machines are a great addition!');
