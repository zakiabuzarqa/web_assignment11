CREATE DATABASE IF NOT EXISTS student_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    major VARCHAR(100) NOT NULL,
    gpa DECIMAL(3,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO students (name, email, major, gpa) VALUES
('زكي عاطف أبو زرقة', 'zakizarqa789@gmail.com', 'هندسة الحاسوب', 3.90),
('أحمد محمد علي', 'ahmed@example.com', 'هندسة البرمجيات', 3.75),
('سارة محمود حسن', 'sara@example.com', 'علوم الحاسوب', 3.82),
('خالد يوسف عمر', 'khaled@example.com', 'تكنولوجيا المعلومات', 3.40),
('مريم عبد الله', 'maryam@example.com', 'هندسة الحاسوب', 3.95),
('عمر طارق إبراهيم', 'omar@example.com', 'هندسة البرمجيات', 3.20),
('فاطمة سعيد', 'fatima@example.com', 'علوم الحاسوب', 3.65),
('ياسين مصطفى', 'yassin@example.com', 'تكنولوجيا المعلومات', 3.10),
('نور الهدى إبراهيم', 'nour@example.com', 'هندسة البرمجيات', 3.88),
('حمزة بلال', 'hamza@example.com', 'هندسة الحاسوب', 3.50),
('ليان خليل', 'layan@example.com', 'علوم الحاسوب', 3.70),
('يوسف أيمن', 'youssef@example.com', 'تكنولوجيا المعلومات', 3.30);