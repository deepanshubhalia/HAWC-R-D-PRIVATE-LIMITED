-- Create auth_user table
CREATE TABLE auth_user (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(255) NOT NULL UNIQUE,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME,
  updated_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create teachers table
CREATE TABLE teachers (
  id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT(11) UNSIGNED NOT NULL,
  university_name VARCHAR(255) NOT NULL,
  gender ENUM('Male', 'Female', 'Other') NOT NULL,
  year_joined INT(4) NOT NULL,
  subject VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  created_at DATETIME,
  updated_at DATETIME,
  FOREIGN KEY (user_id) REFERENCES auth_user(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data
INSERT INTO auth_user (email, first_name, last_name, password, created_at, updated_at) VALUES
('john.doe@example.com', 'John', 'Doe', '$2y$10$example_hash_1', NOW(), NOW()),
('jane.smith@example.com', 'Jane', 'Smith', '$2y$10$example_hash_2', NOW(), NOW());

INSERT INTO teachers (user_id, university_name, gender, year_joined, subject, phone, created_at, updated_at) VALUES
(1, 'Harvard University', 'Male', 2020, 'Mathematics', '1234567890', NOW(), NOW()),
(2, 'Stanford University', 'Female', 2019, 'Physics', '0987654321', NOW(), NOW());
