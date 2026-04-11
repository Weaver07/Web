-- =====================================
-- CREATE DATABASE
-- =====================================
CREATE DATABASE grab_app;
USE grab_app;

-- =====================================
-- USERS TABLE
-- =====================================
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- DRIVERS TABLE
-- =====================================
CREATE TABLE drivers (
    driver_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    vehicle_type VARCHAR(50),
    plate_number VARCHAR(20),
    status ENUM('available', 'busy', 'offline') DEFAULT 'offline',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- RIDES TABLE
-- =====================================
CREATE TABLE rides (
    ride_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    driver_id INT NULL,
    pickup_location TEXT NOT NULL,
    dropoff_location TEXT NOT NULL,
    fare DECIMAL(10,2) DEFAULT 0,
    status ENUM('requested', 'accepted', 'ongoing', 'completed', 'cancelled') DEFAULT 'requested',
    requested_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES drivers(driver_id) ON DELETE SET NULL
);

-- =====================================
-- PAYMENTS TABLE
-- =====================================
CREATE TABLE payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    ride_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (ride_id) REFERENCES rides(ride_id) ON DELETE CASCADE
);

-- =====================================
-- OPTIONAL: DRIVER LOCATION (for future GPS)
-- =====================================
CREATE TABLE driver_locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT,
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (driver_id) REFERENCES drivers(driver_id) ON DELETE CASCADE
);

-- =====================================
-- SAMPLE DATA (TESTING)
-- =====================================

-- Users
INSERT INTO users (name, email, password, phone) VALUES
('Juan Dela Cruz', 'juan@email.com', MD5('123456'), '09123456789'),
('Maria Santos', 'maria@email.com', MD5('123456'), '09987654321');

-- Drivers
INSERT INTO drivers (name, phone, vehicle_type, plate_number, status) VALUES
('Pedro Driver', '09111111111', 'Car', 'ABC123', 'available'),
('Jose Driver', '09222222222', 'Motorcycle', 'XYZ789', 'available');

-- Sample Ride
INSERT INTO rides (user_id, driver_id, pickup_location, dropoff_location, fare, status)
VALUES (1, 1, 'UP Diliman', 'SM North EDSA', 150.00, 'completed');

-- Sample Payment
INSERT INTO payments (ride_id, amount, payment_method, payment_status)
VALUES (1, 150.00, 'cash', 'paid');