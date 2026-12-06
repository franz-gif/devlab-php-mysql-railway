CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  course VARCHAR(50) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, course) VALUES
('Juan Dela Cruz', 'BSIT'),
('Maria Santos', 'BSCS'),
('Jose Reyes', 'BSIS');
