-- Create Database
CREATE DATABASE IF NOT EXISTS event_portal;
USE event_portal;

-- Create Table: events
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Sample Data
INSERT INTO events (event_name, event_date, description) VALUES
('Music Concert', '2025-10-10', 'Live concert featuring local bands'),
('Tech Meetup', '2025-10-15', 'Monthly meetup for tech enthusiasts'),
('Art Exhibition', '2025-10-20', 'Exhibition showcasing contemporary art'),
('Charity Run', '2025-10-25', '5K run for charity'),
('Food Festival', '2025-10-30', 'Festival with food stalls from around the world'),
('Startup Pitch', '2025-11-05', 'Pitching event for startups to investors');
