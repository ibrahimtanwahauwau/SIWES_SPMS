# Day 1 — Introduction to Relational Databases and MySQL

## 1. Learning objectives
By the end of this lesson, you should be able to:
- Explain what a database and a DBMS are.
- Distinguish a relational database from a spreadsheet or ordinary file.
- Explain tables, rows, columns, records, and fields.
- Describe how MySQL and phpMyAdmin fit into a local development environment.
- Start and verify the MySQL service in XAMPP.
- Identify suitable data types at an introductory level.

## 2. What is a database?
A database is an organized collection of related data stored so that it can be retrieved, changed, and managed efficiently. A student system might store student numbers, names, email addresses, programmes, and registration dates.

A database is not simply a folder of files. A database management system (DBMS) provides mechanisms for defining structures, querying data, enforcing rules, controlling access, and managing concurrent operations.

## 3. Important terms
- **DBMS:** Software used to create and manage databases.
- **Relational database:** A database that organizes data into related tables.
- **Table:** A structure containing rows and columns.
- **Row / record:** One stored instance, such as one student.
- **Column / field:** One attribute, such as `email`.
- **Schema:** The defined structure of a database, including tables, columns, and constraints.
- **Query:** A request or instruction sent to the DBMS, commonly written in SQL.

## 4. Why relational databases?
Suppose every student record repeats a programme name, programme duration, and department details. Repetition creates update problems: changing a department name may require editing many student rows. A relational design stores shared facts once and connects tables using keys.

Relational databases help reduce unnecessary duplication and enforce data integrity. They do not automatically make every design good; the tables and relationships must be designed carefully.

## 5. What are MySQL, SQL, and phpMyAdmin?
- **MySQL** is a relational database management system.
- **SQL** (Structured Query Language) is the language used to define, query, and manipulate relational data.
- **phpMyAdmin** is a web-based interface for administering MySQL or compatible MariaDB servers. It is a client tool, not the database server itself.
- **XAMPP** bundles services and tools commonly used for local PHP development, including Apache and a MySQL-compatible database service.

The usual local workflow is: start the database service in XAMPP Control Panel, open phpMyAdmin in a browser, select a database, and execute SQL.

## 6. Starting and checking the local server
1. Open XAMPP Control Panel.
2. Start **MySQL**. Apache is only needed for phpMyAdmin and PHP web pages.
3. If you use phpMyAdmin, start Apache too.
4. Open `http://localhost/phpmyadmin/`.
5. Confirm that the server interface loads and that you can see the database list.

If MySQL fails to start, do not immediately reinstall XAMPP. Record the error message and check whether another database service is already using the configured port.

## 7. Introductory data types
Common MySQL data types include:

| Type | Typical use | Example |
|---|---|---|
| `INT` | Whole-number identifiers or counts | `42` |
| `VARCHAR(100)` | Variable-length text | `Computer Science` |
| `TEXT` | Longer text | A biography |
| `DATE` | Calendar date | `2026-12-19` |
| `DATETIME` | Date and time | `2026-12-19 09:30:00` |
| `DECIMAL(10,2)` | Exact decimal values | `1250.50` |
| `BOOLEAN` | True/false-style values (MySQL treats this as a tiny integer) | `1` |

Choose a type based on the meaning and valid range of the data. Do not store every value as text.

## 8. First SQL inspection
Run this in phpMyAdmin's SQL tab:

```sql
SELECT VERSION() AS mysql_version;
SELECT DATABASE() AS currently_selected_database;
SHOW DATABASES;
```

`SELECT VERSION()` reports the server version. `SELECT DATABASE()` reports the currently selected database; it may return `NULL` if none is selected. `SHOW DATABASES` lists databases visible to your account.

## 9. Practical exercise
Use `notes.txt` for the experiments and evidence checklist. Do not create the final SPMS tables yet; that design comes later in the week.

## 10. Review questions
1. What is the difference between a database and a DBMS?
2. What is the difference between a row and a column?
3. Is phpMyAdmin the database server? Explain.
4. Why might a relational design use separate `students` and `programmes` tables?
5. Which data type would you choose for a student's date of birth, and why?

## 11. Key takeaway
A relational database stores structured data in tables and connects related facts through defined relationships. MySQL manages the data; SQL communicates with it; phpMyAdmin provides a graphical administration interface.
