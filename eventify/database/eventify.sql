CREATE DATABASE IF NOT EXISTS eventify;
USE eventify;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  description TEXT,
  category VARCHAR(100) NOT NULL,
  event_date DATE NOT NULL,
  location VARCHAR(180) NOT NULL,
  seats INT NOT NULL DEFAULT 30,
  image VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  event_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Admin Eventify', 'admin@eventify.com', '$2y$10$YvE5yX1Jc1VJk1gGvL2RGeMWyy5DGfVfTc3stD.kkE1BgtcnzPPua', 'admin');

INSERT INTO events (title, description, category, event_date, location, seats, image) VALUES
('Atelier UX/UI Design', 'Un atelier pratique pour apprendre les bases du design d’interface.', 'Design', '2026-09-12', 'Paris', 25, 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=700'),
('Conférence Marketing Digital', 'Une conférence autour des réseaux sociaux, de la stratégie et du branding.', 'Marketing', '2026-09-20', 'Lyon', 40, 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=700'),
('Workshop HTML CSS', 'Un workshop simple pour créer une page web responsive.', 'Développement', '2026-10-05', 'Marseille', 30, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=700'),
('Meetup Communication', 'Rencontre entre étudiants et professionnels de la communication.', 'Communication', '2026-10-18', 'Bordeaux', 35, 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=700'),
('Masterclass Personal Branding', 'Créer une image professionnelle forte pour LinkedIn et son portfolio.', 'Marketing', '2026-11-02', 'Paris', 20, 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?w=700');
