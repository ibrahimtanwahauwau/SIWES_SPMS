-- Week 4 Day 5: initial Student Profile Management System schema.
-- Read before running. This creates objects if they do not already exist.
-- It does not drop tables or databases.
CREATE DATABASE IF NOT EXISTS spms_training
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE spms_training;

CREATE TABLE IF NOT EXISTS departments (
    department_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_code VARCHAR(15) NOT NULL UNIQUE,
    department_name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS programmes (
    programme_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_id INT UNSIGNED NOT NULL,
    programme_code VARCHAR(20) NOT NULL UNIQUE,
    programme_name VARCHAR(120) NOT NULL,
    award VARCHAR(60) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_programmes_department
        FOREIGN KEY (department_id)
        REFERENCES departments(department_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS students (
    student_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    programme_id INT UNSIGNED NOT NULL,
    matric_number VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(60) NOT NULL,
    middle_name VARCHAR(60) NULL,
    last_name VARCHAR(60) NOT NULL,
    email VARCHAR(120) NULL UNIQUE,
    phone VARCHAR(25) NULL,
    date_of_birth DATE NULL,
    level TINYINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT chk_spms_student_level
        CHECK (level IN (100, 200, 300, 400, 500, 600)),
    CONSTRAINT fk_students_programme
        FOREIGN KEY (programme_id)
        REFERENCES programmes(programme_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB;

SHOW TABLES;
