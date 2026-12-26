-- Week 4 Day 3: isolated database for constraint experiments.
-- No DROP statements are used. If you already created this schema with
-- different definitions, inspect it before assuming this script changes it.
CREATE DATABASE IF NOT EXISTS siwes_constraints_lab;
USE siwes_constraints_lab;

CREATE TABLE IF NOT EXISTS departments (
    department_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(15) NOT NULL UNIQUE,
    department_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
    student_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    matric_number VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(60) NOT NULL,
    level TINYINT UNSIGNED NOT NULL,
    department_id INT UNSIGNED NOT NULL,
    CONSTRAINT chk_student_level CHECK (level IN (100, 200, 300, 400, 500, 600)),
    CONSTRAINT fk_lab_student_department
        FOREIGN KEY (department_id)
        REFERENCES departments(department_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO departments (department_code, department_name)
VALUES ('CSC', 'Computer Science')
ON DUPLICATE KEY UPDATE department_name = VALUES(department_name);

SELECT * FROM departments;
DESCRIBE students;

-- Valid example: uses an existing department.
INSERT INTO students (matric_number, first_name, level, department_id)
SELECT 'LAB/CS/001', 'Amina', 400, department_id
FROM departments
WHERE department_code = 'CSC'
AND NOT EXISTS (
    SELECT 1 FROM students WHERE matric_number = 'LAB/CS/001'
);

SELECT * FROM students;

-- Perform the invalid tests described in notes.txt one at a time.
-- Do not uncomment all tests together: a rejected statement may stop
-- later statements in some SQL interfaces.
-- Duplicate unique value:
-- INSERT INTO departments (department_code, department_name)
-- VALUES ('CSC', 'Duplicate Computer Science');
--
-- Missing NOT NULL value:
-- INSERT INTO students (matric_number, first_name, level, department_id)
-- VALUES ('LAB/CS/002', NULL, 300, 1);
--
-- Invalid foreign key:
-- INSERT INTO students (matric_number, first_name, level, department_id)
-- VALUES ('LAB/CS/003', 'Musa', 300, 999999);
--
-- Invalid CHECK value (on a MySQL version that enforces CHECK):
-- INSERT INTO students (matric_number, first_name, level, department_id)
-- VALUES ('LAB/CS/004', 'Maryam', 900, 1);
