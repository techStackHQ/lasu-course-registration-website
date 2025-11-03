-- Create database
CREATE DATABASE IF NOT EXISTS lasu_registration;
USE lasu_registration;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(255) NOT NULL,
    matric_number VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    level INT NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL,
    course_title VARCHAR(255) NOT NULL,
    units INT NOT NULL,
    semester VARCHAR(20) NOT NULL, -- 'rain' or 'harmattan'
    level INT NOT NULL
);

-- Registrations table
CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(20) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_registration (student_id, course_id, semester, academic_year)
);

-- Insert sample courses for 100 Level - Rain Semester
INSERT INTO courses (course_code, course_title, units, semester, level) VALUES
('CSC101', 'Introduction to Computer Science', 3, 'rain', 100),
('MTH101', 'General Mathematics I', 3, 'rain', 100),
('PHY101', 'General Physics I', 3, 'rain', 100),
('CHM101', 'General Chemistry I', 3, 'rain', 100),
('GST111', 'Communication in English', 2, 'rain', 100),
('GST113', 'Nigerian Peoples and Culture', 2, 'rain', 100);

-- Insert sample courses for 100 Level - Harmattan Semester
INSERT INTO courses (course_code, course_title, units, semester, level) VALUES
('CSC102', 'Introduction to Problem Solving', 3, 'harmattan', 100),
('MTH102', 'General Mathematics II', 3, 'harmattan', 100),
('PHY102', 'General Physics II', 3, 'harmattan', 100),
('CHM102', 'General Chemistry II', 3, 'harmattan', 100),
('GST112', 'Logic and Philosophy', 2, 'harmattan', 100),
('BIO101', 'General Biology', 3, 'harmattan', 100);

-- Insert sample courses for 200 Level - Rain Semester
INSERT INTO courses (course_code, course_title, units, semester, level) VALUES
('CSC201', 'Computer Programming I', 4, 'rain', 200),
('CSC203', 'Data Structures', 3, 'rain', 200),
('MTH201', 'Mathematical Methods I', 3, 'rain', 200),
('CSC205', 'Operating Systems', 3, 'rain', 200),
('GST211', 'Entrepreneurship Studies', 2, 'rain', 200);

-- Insert sample courses for 200 Level - Harmattan Semester
INSERT INTO courses (course_code, course_title, units, semester, level) VALUES
('CSC202', 'Computer Programming II', 4, 'harmattan', 200),
('CSC204', 'Database Management Systems', 3, 'harmattan', 200),
('MTH202', 'Mathematical Methods II', 3, 'harmattan', 200),
('CSC206', 'Computer Architecture', 3, 'harmattan', 200),
('STA201', 'Probability and Statistics', 3, 'harmattan', 200);