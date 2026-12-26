# Day 5 — Practical Database Design for the Student Profile Management System

## 1. Learning objectives
By the end of this lesson, you should be able to:
- Translate a small set of SPMS requirements into entities and relationships.
- Explain the purpose of each proposed table.
- Create the initial SPMS database schema.
- Insert parent records before child records.
- Verify tables, columns, keys, and sample records.
- Identify what is intentionally outside this week's scope.

## 2. Scope of this first schema
This is an educational starting schema for the Student Profile Management System. It includes:
- `departments`
- `programmes`
- `students`

It does not yet implement user accounts, login, password storage, roles, sessions, file uploads, or audit logging. Those features need additional requirements and security decisions. Do not add a plaintext password column to the students table.

## 3. Initial business rules
For this training model:
1. A department can offer multiple programmes.
2. Each programme belongs to one department.
3. Each student is registered under one programme.
4. Matriculation number is required and unique.
5. Student first name and last name are required.
6. Email is optional in this initial model, but if supplied it must be unique.
7. A student record stores a date of birth only if known; therefore it may be `NULL`.
8. The schema uses InnoDB to support foreign keys.

These are proposed rules for practice. Confirm actual institutional requirements before treating them as final.

## 4. Table design
### departments
Stores department names and a unique department code.

### programmes
Stores programme names and connects each programme to its department using `department_id`.

### students
Stores student profile details and connects each student to a programme using `programme_id`.

## 5. Create the schema
Read and execute `practical/01_create_spms_schema.sql`. The script:
- creates the `spms_training` database if it does not exist;
- selects that database;
- creates the three tables if they do not exist;
- uses primary keys, unique constraints, and foreign keys;
- does not delete existing data or tables.

If you have already created tables with different definitions, `CREATE TABLE IF NOT EXISTS` will not modify them. Inspect your existing schema rather than assuming it was updated.

## 6. Insert sample data
Execute `practical/02_insert_sample_data.sql` after the schema script. It inserts example departments, programmes, and students. The inserts use unique codes and matriculation numbers; if you change the sample data, keep those unique values distinct.

The sample email addresses use the reserved `.test` domain.

## 7. Verify your design
Execute `practical/03_verify_spms_schema.sql`. It includes:
- `SHOW TABLES`;
- `DESCRIBE` statements;
- a query joining students to programmes and departments.

A join combines related rows using matching key values. In this case, the student row's `programme_id` matches the programme table's primary key, and the programme's `department_id` matches the department table's primary key.

## 8. What to inspect if something fails
- Is the MySQL service running?
- Did you execute the schema script before the sample-data script?
- Did you select the correct database?
- Are table and column names spelled exactly as shown?
- Did you accidentally run a statement twice that uses a non-unique sample value?
- Does the error mention a foreign-key type mismatch or storage engine issue?

Copy the complete error message when asking for help. Do not hide the line that identifies the SQL statement.

## 9. Design limitations and next steps
This schema is not yet a production-ready application database. Future design work may add:
- user accounts with password hashes (never plaintext passwords);
- role and permission tables;
- profile-change history;
- document metadata and safe file-upload handling;
- status values and lifecycle rules;
- indexes based on measured query needs;
- transactions and backup procedures.

We will add features only when the requirements justify them.

## 10. Review questions
1. Why do programmes reference departments instead of repeating department details in every student row?
2. Why is `matric_number` unique?
3. Why should child records be inserted after parent records?
4. What does an `INNER JOIN` show?
5. Why is this schema not yet a complete login system?

## 11. Week 4 completion checklist
- [ ] I can explain the difference between MySQL, SQL, and phpMyAdmin.
- [ ] I can create a database and a table.
- [ ] I can insert, select, update, and delete sample rows.
- [ ] I understand primary keys, foreign keys, and constraints.
- [ ] I can explain 1:1, 1:M, and M:N relationships.
- [ ] I can describe the SPMS tables and their relationships.
- [ ] I ran the verification queries and reviewed the results.

## 12. Key takeaway
Good database design starts with requirements and relationships, then uses tables, keys, and constraints to represent those rules. The SPMS schema created today is the foundation for later PHP-MySQL integration.
