# Day 2 — SQL Fundamentals: Creating and Manipulating Data

## 1. Learning objectives
You will learn to:
- Recognize the main categories of SQL statements.
- Create a database and a table.
- Insert, retrieve, update, and delete records.
- Filter, sort, and limit query results.
- Use SQL comments and understand why a `WHERE` clause matters.

## 2. Main SQL statement groups
- **DDL (Data Definition Language):** Defines structures, e.g. `CREATE`, `ALTER`.
- **DML (Data Manipulation Language):** Changes rows, e.g. `INSERT`, `UPDATE`, `DELETE`.
- **DQL (Data Query Language):** Retrieves rows, chiefly `SELECT`.
- **DCL (Data Control Language):** Controls privileges, e.g. `GRANT`, `REVOKE`.
- **TCL (Transaction Control Language):** Controls transactions, e.g. `COMMIT`, `ROLLBACK`.

Different textbooks classify `SELECT` slightly differently; treating it as DQL is common in introductory teaching.

## 3. Create a practice database
Run the following script from `practical/01_create_practice_database.sql`. It creates a separate learning database called `siwes_sql_lab`. It does not delete an existing database.

```sql
CREATE DATABASE IF NOT EXISTS siwes_sql_lab;
USE siwes_sql_lab;
```

`IF NOT EXISTS` prevents an error if the database already exists. `USE` selects it for subsequent statements in the current SQL session.

## 4. Create a table
A table definition specifies column names, data types, and rules. See `practical/02_create_students_table.sql`.

```sql
CREATE TABLE IF NOT EXISTS students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    matric_number VARCHAR(30) NOT NULL UNIQUE,
    first_name VARCHAR(60) NOT NULL,
    last_name VARCHAR(60) NOT NULL,
    email VARCHAR(120) UNIQUE,
    level TINYINT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

`AUTO_INCREMENT` generates a new integer identifier when one is not supplied. `PRIMARY KEY` uniquely identifies each row. `NOT NULL` requires a value. `UNIQUE` prevents duplicate values in that column.

## 5. Insert records
Use `INSERT INTO` to add rows. Name the columns explicitly:

```sql
INSERT INTO students
    (matric_number, first_name, last_name, email, level)
VALUES
    ('UMYU/CS/001', 'Amina', 'Yusuf', 'amina@example.test', 400),
    ('UMYU/CS/002', 'Musa', 'Ibrahim', 'musa@example.test', 300);
```

The example uses reserved `.test` email addresses. They are sample data, not real contact details.

## 6. Retrieve records with SELECT
```sql
SELECT * FROM students;
SELECT first_name, last_name, level FROM students;
SELECT * FROM students WHERE level = 400;
SELECT * FROM students ORDER BY last_name ASC;
SELECT * FROM students LIMIT 5;
```

- `*` means all columns.
- `WHERE` filters rows.
- `ORDER BY` sorts results; `ASC` is ascending and `DESC` descending.
- `LIMIT` restricts the number of returned rows.

## 7. Update records safely
```sql
UPDATE students
SET level = 400
WHERE matric_number = 'UMYU/CS/002';
```

The `WHERE` clause identifies which row(s) should change. Without it, every row in the table is updated. Before running an update, run a matching `SELECT` with the same `WHERE` condition to inspect the target rows.

## 8. Delete records safely
```sql
DELETE FROM students
WHERE matric_number = 'UMYU/CS/002';
```

Without `WHERE`, every row is deleted. Before a delete, run a matching `SELECT` first. A delete removes rows; it does not remove the table definition.

## 9. Useful filtering operators
- `=` equal to
- `<>` or `!=` not equal to
- `>` greater than; `<` less than
- `>=` / `<=` greater than or equal / less than or equal
- `AND`, `OR`, `NOT` combine conditions
- `LIKE` pattern matching, where `%` represents any sequence and `_` one character
- `IN` matches any value in a list
- `BETWEEN` checks an inclusive range

Examples:
```sql
SELECT * FROM students WHERE level >= 300;
SELECT * FROM students WHERE first_name LIKE 'A%';
SELECT * FROM students WHERE level IN (300, 400);
SELECT * FROM students WHERE level BETWEEN 200 AND 400;
```

## 10. Practical work
Run the SQL files in `practical/` in numerical order. Follow `notes.txt` for experiments and expected checks.

## 11. Review questions
1. What is the difference between `CREATE TABLE` and `INSERT`?
2. What does `WHERE` do?
3. What is the danger of an `UPDATE` without `WHERE`?
4. How do `ORDER BY` and `LIMIT` affect a result?
5. Why should you list column names in an `INSERT` statement?

## 12. Key takeaway
SQL is used both to define database structures and to work with the data stored in them. Learn to inspect the target rows before changing or deleting them.
