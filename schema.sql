-- Create Database
CREATE DATABASE IF NOT EXISTS resume_db;
USE resume_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create personal_info table
CREATE TABLE IF NOT EXISTS personal_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create about table
CREATE TABLE IF NOT EXISTS about (
    id INT AUTO_INCREMENT PRIMARY KEY,
    content TEXT NOT NULL,
    image_path VARCHAR(255) DEFAULT 'assets/images/about-hero.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create technical_skills table
CREATE TABLE IF NOT EXISTS technical_skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(100) NOT NULL,
    description TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create projects table
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    tech_used VARCHAR(255) NOT NULL,
    image_path VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create education table
CREATE TABLE IF NOT EXISTS education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    degree VARCHAR(255) NOT NULL,
    institution VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create certifications table
CREATE TABLE IF NOT EXISTS certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert admin user (password: admin123)
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$TogudG6KkCqeMr7V42YVVOsgmp4bCkKvIGK3wCIMiYAjZy3jdsT6a');

-- Insert personal info
INSERT INTO personal_info (name, title, description) VALUES
('Raine Caldo', 'Software Engineer', 'I am a software engineer with expertise in building robust, efficient, and scalable web applications. Skilled in full-stack development, clean coding practices, and problem-solving, I create solutions that drive real impact and innovation.');

-- Insert about content
INSERT INTO about (content, image_path) VALUES
('Hello! I''m Raine Caldo, a software engineer passionate about building efficient, user-friendly web applications. I enjoy exploring new technologies, solving complex problems, and creating solutions that make a real impact. My life motto: "Code with purpose, learn continuously, and always improve."

Beyond coding, I experiment with design, digital art, and UI/UX. My strengths include adaptability, creativity, and attention to detail, while I continue to grow in public speaking and leadership. I aspire to join teams that value innovation, collaboration, and meaningful solutions.', 'assets/images/about-hero.png');

-- Insert technical skills
INSERT INTO technical_skills (category, description) VALUES
('Frontend', 'HTML, CSS, Tailwind CSS, JavaScript'),
('Backend', 'PHP, MySQL, REST APIs'),
('Tools', 'Git, GitHub, VS Code, Figma');

-- Insert projects
INSERT INTO projects (title, description, tech_used, image_path) VALUES
('School Newspaper System', 'A web-based system for managing school newspaper articles with a kid-friendly, modern interface. Writers can upload articles with images, request edits, and authors can accept or reject them. Admins can delete posts and notify authors, while shared articles are displayed in a dedicated page for collaborative editing.', 'HTML, Tailwind CSS, PHP, MySQL', 'assets/images/project1.jpg'),
('Fiverr Clone System', 'A full-featured freelance marketplace web application where users can offer and purchase services, featuring project listings, user profiles, and secure transactions, mimicking the core functionality of Fiverr.', 'HTML, Tailwind CSS, PHP, MySQL', 'assets/images/project2.jpg');

-- Insert education
INSERT INTO education (degree, institution) VALUES
('Bachelor of Science in Computer Science', 'Emilio Aguinaldo College – Cavite');

-- Insert certifications
INSERT INTO certifications (title) VALUES
('Responsive Web Development (Certification)'),
('PHP & MySQL Development Certificate'),
('Google Cloud Fundamentals: Core Infrastructure');