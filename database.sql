-- Database: portofolio4_db
-- Create database
CREATE DATABASE IF NOT EXISTS portofolio4_db;
USE portofolio4_db;

-- Table: admin
CREATE TABLE IF NOT EXISTS admin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$N9qo8uLOickgx2ZMRZoMy.MqrqQzBZN0UfGNEKH9nXJVNJ5LW5P2G');


-- Table: profile
CREATE TABLE IF NOT EXISTS profile (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    headline VARCHAR(200) NOT NULL,
    foto VARCHAR(255) DEFAULT 'default.jpg',
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default profile
INSERT INTO profile (nama, headline, foto, description) VALUES 
('Riska Suhela', 'UI/UX Designer & Web Developer', 'default.jpg', 'Saya adalah seorang UI/UX Designer dan Web Developer yang memiliki minat dalam menciptakan tampilan antarmuka yang modern, bersih, dan mudah digunakan.');


-- Table: about
CREATE TABLE IF NOT EXISTS about (
    id INT PRIMARY KEY AUTO_INCREMENT,
    photo VARCHAR(255) DEFAULT 'default.jpg',
    description TEXT,
    projects INT DEFAULT 0,
    experience INT DEFAULT 0,
    awards INT DEFAULT 0,
    cv_file VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default about
INSERT INTO about (photo, description, projects, experience, awards, cv_file) VALUES 
('default.jpg', 'Saya adalah seorang UI/UX Designer dan Web Developer yang memiliki minat dalam menciptakan tampilan antarmuka yang modern, bersih, dan mudah digunakan. Saya senang menggabungkan estetika desain dengan fungsionalitas sistem.', 15, 3, 2, '');

-- Table: skills
CREATE TABLE IF NOT EXISTS skills (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_skill VARCHAR(100) NOT NULL,
    level INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default skills
INSERT INTO skills (nama_skill, level) VALUES 
('HTML & CSS', 90),
('JavaScript', 75),
('PHP & MySQL', 80),
('UI/UX Design', 85),
('Figma', 70);

-- Table: projects
CREATE TABLE IF NOT EXISTS projects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama_project VARCHAR(200) NOT NULL,
    deskripsi TEXT,
    link VARCHAR(255) DEFAULT '#',
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default projects
INSERT INTO projects (nama_project, deskripsi, link, gambar) VALUES 
('Portofolio Pribadi', 'Website portofolio personal dengan desain modern', '#', 'default.jpg'),
('E-Commerce Website', 'Toko online dengan fitur keranjang belanja', '#', 'default.jpg'),
('Dashboard Admin', 'Panel admin untuk mengelola konten website', '#', 'default.jpg');

-- Table: contact
CREATE TABLE IF NOT EXISTS contact (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) DEFAULT '',
    whatsapp VARCHAR(50) DEFAULT '',
    instagram VARCHAR(100) DEFAULT '',
    linkedin VARCHAR(100) DEFAULT '',
    github VARCHAR(100) DEFAULT '',
    twitter VARCHAR(100) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default contact
INSERT INTO contact (email, whatsapp, instagram, linkedin, github, twitter) VALUES 
('riska@example.com', '6281234567890', 'https://instagram.com/riska', 'https://linkedin.com/in/riska', 'https://github.com/riska', 'https://twitter.com/riska');

-- Table: contact_messages (for contact form submissions)
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    position VARCHAR(100) NOT NULL,
    company VARCHAR(100) NOT NULL,
    content TEXT NOT NULL,
    photo VARCHAR(255) DEFAULT 'default.jpg',
    rating INT DEFAULT 5,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert sample testimonials
INSERT INTO testimonials (name, position, company, content, rating) VALUES 
('Ahmad Fauzi', 'Project Manager', 'Tech Solutions', 'Riska sangat profesional dalam mengerjakan project website kami. Hasilnya melebihi ekspektasi dan delivered tepat waktu.', 5),
('Siti Nurhaliza', 'CEO', 'Creative Agency', 'Desain UI/UX yang dibuat Riska sangat modern dan user-friendly. Highly recommended!', 5),
('Budi Santoso', 'Developer', 'Startup Indonesia', 'Bekerja sama dengan Riska sangat menyenangkan. Kode yang ditulis clean dan well-documented.', 4);

-- Table: project_tags (for tech stack tags)
CREATE TABLE IF NOT EXISTS project_tags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    project_id INT NOT NULL,
    tag_name VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Insert sample tags for projects
INSERT INTO project_tags (project_id, tag_name) VALUES 
(1, 'HTML'), (1, 'CSS'), (1, 'JavaScript'),
(2, 'PHP'), (2, 'MySQL'), (2, 'Bootstrap'),
(3, 'React'), (3, 'Node.js'), (3, 'MongoDB');
