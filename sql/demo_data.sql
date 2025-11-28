-- =====================================================
-- Lost and Found CMS - Demo Data
-- =====================================================
-- This file contains sample data to populate the database for testing
-- Includes demo users, sample items, and additional categories
-- =====================================================

USE lost_found_cms;

-- Insert demo users with secure password hashes
INSERT INTO users (username, email, password_hash, first_name, last_name, phone) VALUES
('admin', 'admin@lostfound.com', '$2y$10$gpQ8GBE.hllsz9.sJQ8wSuequ7PH8HmlpGA.dklYS8Qyfc3F1D/36', 'Admin', 'User', '555-0001'),
('john_doe', 'john.doe@email.com', '$2y$10$gpQ8GBE.hllsz9.sJQ8wSuequ7PH8HmlpGA.dklYS8Qyfc3F1D/36', 'John', 'Doe', '555-0101'),
('jane_smith', 'jane.smith@email.com', '$2y$10$gpQ8GBE.hllsz9.sJQ8wSuequ7PH8HmlpGA.dklYS8Qyfc3F1D/36', 'Jane', 'Smith', '555-0102'),
('mike_wilson', 'mike.wilson@email.com', '$2y$10$gpQ8GBE.hllsz9.sJQ8wSuequ7PH8HmlpGA.dklYS8Qyfc3F1D/36', 'Mike', 'Wilson', '555-0103'),
('sarah_jones', 'sarah.jones@email.com', '$2y$10$gpQ8GBE.hllsz9.sJQ8wSuequ7PH8HmlpGA.dklYS8Qyfc3F1D/36', 'Sarah', 'Jones', '555-0104'),
('demo', 'demo@example.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewdBPj2ZxQQxqK6O', 'Demo', 'User', '555-0123');

-- Insert sample lost and found items
INSERT INTO items (user_id, title, description, category, status, location, date_lost_found, contact_info, image_path, is_resolved) VALUES
-- Lost Items
(2, 'iPhone 13 Pro', 'Lost my iPhone 13 Pro with a blue case. Has a cracked screen protector. Last seen at Central Park near the fountain.', 'Electronics', 'lost', 'Central Park, New York', '2024-01-15', 'Call or text: 555-0101, Reward: $50', NULL, FALSE),
(3, 'Red Leather Wallet', 'Lost my red leather wallet containing driver\'s license, credit cards, and $45 cash. Has my initials "JS" engraved.', 'Personal Items', 'lost', 'Downtown Mall, 3rd Floor', '2024-01-20', 'Email: jane.smith@email.com, Reward: $100', NULL, FALSE),
(4, 'Car Keys with Keychain', 'Lost my car keys with a silver keychain that has a small flashlight attached. Keys are for a Toyota Camry.', 'Keys', 'lost', 'Shopping Center Parking Lot', '2024-01-18', 'Call: 555-0103, Urgent - need to get home', NULL, FALSE),
(5, 'Gold Wedding Ring', 'Lost my gold wedding ring with diamond. Very sentimental value. Lost while gardening in my backyard.', 'Jewelry', 'lost', 'Residential Area, Oak Street', '2024-01-22', 'Call: 555-0104, Large reward for return', NULL, FALSE),
(2, 'Black Backpack', 'Lost my black Jansport backpack with laptop, textbooks, and calculator inside. Has a small tear on the side pocket.', 'Personal Items', 'lost', 'University Library, 2nd Floor', '2024-01-16', 'Text: 555-0101, Contains important school work', NULL, FALSE),

-- Found Items
(3, 'Found: Silver Watch', 'Found a silver watch with leather strap near the bus stop. Looks expensive, want to return to owner.', 'Jewelry', 'found', 'Bus Stop, Main Street', '2024-01-19', 'Contact: jane.smith@email.com', NULL, FALSE),
(4, 'Found: Student ID Card', 'Found a student ID card for "Alex Johnson" from City University. Found in the cafeteria.', 'Documents', 'found', 'University Cafeteria', '2024-01-17', 'Call: 555-0103 or bring to Student Services', NULL, FALSE),
(5, 'Found: Blue Umbrella', 'Found a blue umbrella with polka dots left on the train. Very distinctive pattern.', 'Personal Items', 'found', 'Subway Station, Platform 3', '2024-01-21', 'Email: sarah.jones@email.com', NULL, FALSE),
(2, 'Found: Car Keys', 'Found car keys with a red keychain in the grocery store parking lot. Keys look new.', 'Keys', 'found', 'Grocery Store Parking Lot', '2024-01-20', 'Call: 555-0101 to identify', NULL, FALSE),
(3, 'Found: Children\'s Toy', 'Found a small teddy bear near the playground. Brown color, missing one eye. Seems well-loved.', 'Toys', 'found', 'City Park Playground', '2024-01-18', 'Contact: jane.smith@email.com', NULL, FALSE),
(4, 'Found: Sports Bag', 'Found a gym bag with workout clothes and water bottle. Brand: Nike, color: Black and Red.', 'Sports Equipment', 'found', 'Fitness Center Locker Room', '2024-01-16', 'Call: 555-0103 or check at front desk', NULL, FALSE),
(5, 'Found: Sunglasses', 'Found designer sunglasses (Ray-Ban) with gold frames near the beach entrance.', 'Personal Items', 'found', 'Beach Entrance, Boardwalk', '2024-01-23', 'Email: sarah.jones@email.com to identify', NULL, FALSE),
(2, 'Found: Library Book', 'Found a library book "The Great Gatsby" with library card inside. Book is in good condition.', 'Books', 'found', 'Public Library, Reading Room', '2024-01-19', 'Call: 555-0101 or return to library desk', NULL, FALSE);

-- Insert additional categories for more variety
INSERT INTO categories (name, description) VALUES
('Musical Instruments', 'Guitars, violins, flutes, drums, etc.'),
('Tools', 'Hammers, screwdrivers, power tools, gardening tools'),
('Medical Items', 'Glasses, hearing aids, medical devices, prescriptions'),
('Pet Items', 'Pet tags, leashes, toys, food bowls'),
('Art Supplies', 'Paint brushes, canvases, sketchbooks, art kits');

-- Create indexes for better performance (if not already created)
CREATE INDEX IF NOT EXISTS idx_items_user_id ON items(user_id);
CREATE INDEX IF NOT EXISTS idx_items_status ON items(status);
CREATE INDEX IF NOT EXISTS idx_items_category ON items(category);
CREATE INDEX IF NOT EXISTS idx_items_location ON items(location);
CREATE INDEX IF NOT EXISTS idx_items_date ON items(date_lost_found);
CREATE INDEX IF NOT EXISTS idx_items_resolved ON items(is_resolved);


