-- Run after creating the schema and inserting sample data.
USE spms_training;

SHOW TABLES;

DESCRIBE departments;
DESCRIBE programmes;
DESCRIBE students;

-- Display each student with the related programme and department.
SELECT
    s.matric_number,
    s.first_name,
    s.last_name,
    s.level,
    p.programme_name,
    d.department_name
FROM students AS s
INNER JOIN programmes AS p
    ON s.programme_id = p.programme_id
INNER JOIN departments AS d
    ON p.department_id = d.department_id
ORDER BY s.last_name, s.first_name;

-- Count students per programme.
SELECT
    p.programme_name,
    COUNT(s.student_id) AS student_count
FROM programmes AS p
LEFT JOIN students AS s
    ON p.programme_id = s.programme_id
GROUP BY p.programme_id, p.programme_name
ORDER BY p.programme_name;
