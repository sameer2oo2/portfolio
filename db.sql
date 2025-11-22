-- Create the database
CREATE DATABASE IF NOT EXISTS crazydev_ CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE crazydev_;

-- Create the contact_form table
CREATE TABLE IF NOT EXISTS contact_form (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    whatsapp VARCHAR(20),  -- Adjusted to allow the format for WhatsApp number
    subject VARCHAR(255),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Optional: Insert sample data
INSERT INTO contact_form (name, email, whatsapp, subject, message)
VALUES
('John Doe', 'john@example.com', '1234567890', 'Inquiry', 'Hello, I would like to know more about your services.');
