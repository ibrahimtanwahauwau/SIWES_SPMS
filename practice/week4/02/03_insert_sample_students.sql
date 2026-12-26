-- Run after the students table has been created.
USE siwes_sql_lab;

INSERT INTO students (matric_number, first_name, last_name, email, level)
VALUES
    ('UMYU/CS/001', 'Amina', 'Yusuf', 'amina@example.test', 400),
    ('UMYU/CS/002', 'Musa', 'Ibrahim', 'musa@example.test', 300),
    ('UMYU/CS/003', 'Maryam', 'Sani', 'maryam@example.test', 200);

-- Inspect all sample rows.
SELECT * FROM students;

-- Try the other SELECT examples in the Day 2 lesson.
