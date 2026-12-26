# Day 3 — Primary Keys, Foreign Keys, and Constraints

## 1. Learning objectives
By the end of this lesson, you should be able to:
- Explain candidate keys, primary keys, and foreign keys at an introductory level.
- Explain why constraints protect data integrity.
- Use `NOT NULL`, `UNIQUE`, `DEFAULT`, `CHECK`, and foreign-key constraints.
- Understand referential integrity and basic delete/update rules.

## 2. Keys
A **key** is an attribute or set of attributes used to identify or connect records.

- **Candidate key:** A minimal attribute set that can uniquely identify a row.
- **Primary key (PK):** The candidate key selected as the table's main identifier.
- **Alternate key:** A candidate key not selected as the primary key.
- **Foreign key (FK):** A column or set of columns whose values reference a key in another table.
- **Composite key:** A key made from more than one column.

A primary key must be unique and cannot be `NULL`. A table has one primary-key constraint, although that key may consist of multiple columns.

## 3. Constraints
Constraints are rules enforced by the database:
- `NOT NULL`: a value must be supplied.
- `UNIQUE`: duplicate values are rejected.
- `DEFAULT`: supplies a value when an insert omits the column.
- `CHECK`: validates a condition (enforced in modern MySQL versions; check the server version).
- `PRIMARY KEY`: uniquely identifies each row.
- `FOREIGN KEY`: ensures referenced values exist, subject to the configured rules.

## 4. Foreign keys and referential integrity
Suppose a `departments` table contains department records and a `students` table contains a `department_id`. A foreign key from `students.department_id` to `departments.department_id` prevents a student from referring to a department that does not exist.

This is called referential integrity. It prevents orphan references.

## 5. ON DELETE and ON UPDATE
Foreign keys can specify what happens when a referenced parent row is changed:
- `RESTRICT` / `NO ACTION`: prevent the parent change when dependent rows exist (exact timing depends on the engine).
- `CASCADE`: propagate the change or deletion to dependent rows.
- `SET NULL`: set the child foreign-key value to `NULL`, which requires that the column permit `NULL`.

Choose these actions based on the real business rule. `CASCADE` is powerful and should not be selected automatically.

## 6. Practical schema
The file `practical/01_keys_and_constraints.sql` creates a small `siwes_constraints_lab` database with `departments` and `students` tables. The student table references a valid department.

Read the entire script before executing it. It uses `CREATE DATABASE IF NOT EXISTS` and `CREATE TABLE IF NOT EXISTS`; it does not drop existing objects.

## 7. Test the rules
Try valid inserts first. Then test one invalid condition at a time:
- duplicate matric number;
- missing required first name;
- a department ID that does not exist;
- a level outside the allowed range.

A rejected statement is a useful result: it demonstrates that the constraint is protecting the data. Record the exact error message.

## 8. Important distinction: validation in two places
The database should enforce important data rules, but the application should also validate user input and explain errors clearly. Browser-side checks alone are not sufficient. PHP server-side validation will be covered in later work.

## 9. Review questions
1. Why should a primary key not change casually?
2. How is a foreign key different from a primary key?
3. What problem does `UNIQUE` solve?
4. What is an orphan record?
5. When might `ON DELETE SET NULL` be unsuitable?

## 10. Key takeaway
Keys identify records and connect tables. Constraints make invalid states harder to store, protecting consistency even when data is entered by different applications or users.
