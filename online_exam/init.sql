CREATE DATABASE IF NOT EXISTS online_exam;
USE online_exam;

-- Users table
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100),
  password VARCHAR(100),
  role ENUM('admin','student') DEFAULT 'student'
);

INSERT INTO users (username, password, role) VALUES ('admin', 'admin123', 'admin');

-- Exams table
CREATE TABLE exams (
  exam_id INT AUTO_INCREMENT PRIMARY KEY,
  exam_name VARCHAR(100),
  duration INT
);

-- Questions table
CREATE TABLE questions (
  q_id INT AUTO_INCREMENT PRIMARY KEY,
  exam_id INT,
  question_text TEXT,
  option1 VARCHAR(255),
  option2 VARCHAR(255),
  option3 VARCHAR(255),
  option4 VARCHAR(255),
  correct_answer VARCHAR(255)
);

-- Results table
CREATE TABLE results (
  result_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  exam_id INT,
  score INT,
  total INT,
  date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
