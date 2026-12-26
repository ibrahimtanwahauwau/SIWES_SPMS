-- Run after 01_create_spms_schema.sql.
-- Example-only data. Reserved .test email domain is used.
USE spms_training;

INSERT INTO departments (department_code, department_name)
VALUES
    ('CSC', 'Computer Science'),
    ('MTH', 'Mathematics')
ON DUPLICATE KEY UPDATE
    department_name = VALUES(department_name);

INSERT INTO programmes (department_id, programme_code, programme_name, award)
SELECT d.department_id, 'BSC-CS', 'B.Sc. Computer Science', 'Bachelor of Science'
FROM departments AS d
WHERE d.department_code = 'CSC'
AND NOT EXISTS (
    SELECT 1 FROM programmes WHERE programme_code = 'BSC-CS'
);

INSERT INTO programmes (department_id, programme_code, programme_name, award)
SELECT d.department_id, 'BSC-MTH', 'B.Sc. Mathematics', 'Bachelor of Science'
FROM departments AS d
WHERE d.department_code = 'MTH'
AND NOT EXISTS (
    SELECT 1 FROM programmes WHERE programme_code = 'BSC-MTH'
);

INSERT INTO students
    (programme_id, matric_number, first_name, last_name, email, phone, level)
SELECT p.programme_id, 'TRAIN/CS/001', 'Amina', 'Yusuf',
       'amina@example.test', NULL, 400
FROM programmes AS p
WHERE p.programme_code = 'BSC-CS'
AND NOT EXISTS (
    SELECT 1 FROM students WHERE matric_number = 'TRAIN/CS/001'
);

INSERT INTO students
    (programme_id, matric_number, first_name, last_name, email, phone, level)
SELECT p.programme_id, 'TRAIN/CS/002', 'Musa', 'Ibrahim',
       'musa@example.test', NULL, 300
FROM programmes AS p
WHERE p.programme_code = 'BSC-CS'
AND NOT EXISTS (
    SELECT 1 FROM students WHERE matric_number = 'TRAIN/CS/002'
);

SELECT * FROM departments;
SELECT * FROM programmes;
SELECT * FROM students;
