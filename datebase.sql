CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(100) NOT NULL,
            course VARCHAR(50) NOT NULL,
                year_level VARCHAR(20) NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                    );

                    INSERT INTO students (fullname, course, year_level) VALUES
                    ('Juan Dela Cruz', 'BSIT', '2nd Year'),
                    ('Maria Clara', 'BSCS', '3rd Year');