CREATE DATABASE IF NOT EXISTS explore_galgamuwa;
USE explore_galgamuwa;

CREATE TABLE IF NOT EXISTS places (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL,
    distance_km DECIMAL(4,1) NOT NULL,
    description TEXT NOT NULL,
    latitude DECIMAL(10,8) NOT NULL,
    longitude DECIMAL(11,8) NOT NULL,
    image_url VARCHAR(255) DEFAULT 'default.jpg',
    travel_tips TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin Credentials: Username: admin | Password: adminpassword
INSERT INTO admins (username, password_hash) 
VALUES ('admin', '$2y$10$wT.f9vWJ1lI9X8kYxZ8uOeD.7Fm2Y5P1qX7W9e4R6T8u0V2X4Z2y6')
ON DUPLICATE KEY UPDATE id=id;

-- Seed Data
INSERT INTO places (name, category, distance_km, description, latitude, longitude, travel_tips) VALUES
('Reswehera Rajamaha Viharaya', 'Religious Site', 16.0, 'Ancient cave site featuring a 39-ft standing rock Buddha statue.', 7.99020000, 80.24430000, 'Modest clothing required. Best to visit in early morning.'),
('Galgamuwa Wewa', 'Cultural Attraction', 2.0, 'Scenic town reservoir popular for birdwatching and peaceful walks.', 7.98330000, 80.28330000, 'Ideal for sunset views and evening walks.'),
('Yapahuwa Rock Fortress', 'Heritage', 16.0, '13th-century capital rock fortress renowned for its ornamental granite staircase.', 7.82560000, 80.30610000, 'Wear comfortable climbing shoes.'),
('Aukana Buddha Statue', 'Religious Site', 14.0, 'Iconic 42-ft ancient standing granite Buddha monolith.', 8.02010000, 80.51460000, 'Respectful attire mandatory.'),
('Haththikuchi Temple Complex', 'Religious Site', 5.1, 'Tranquil boulder-monastery ruin complex.', 7.94500000, 80.22100000, 'Quiet environment for nature walks.');