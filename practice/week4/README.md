# Week 4 — MySQL Fundamentals and Database Design

## Purpose
This package introduces relational database concepts, MySQL, SQL, keys, constraints, relationships, ER diagrams, and the first planned database design for the Student Profile Management System (SPMS).

## Learning sequence
1. Day 1 — Relational Databases and MySQL
2. Day 2 — SQL Fundamentals: DDL and CRUD
3. Day 3 — Primary Keys, Foreign Keys, and Constraints
4. Day 4 — Relationships and Entity-Relationship Diagrams
5. Day 5 — Designing the SPMS Database

## How to use this package
- Extract the ZIP.
- Keep the `Week 4` folder inside your repository's `practice` folder.
- Study one day at a time; do not rush through all five days.
- Read that day's Markdown lesson first, then its `notes.txt`.
- Run SQL files in phpMyAdmin's SQL tab or the MySQL command-line client.
- Read each SQL file before executing it. The scripts are training materials, not production deployment scripts.
- Record your results and questions. Screenshots are useful when troubleshooting.

## Environment assumptions
The practicals are written for MySQL supplied by XAMPP on Windows, with phpMyAdmin as the graphical interface. The SQL is also suitable for a compatible MySQL command-line client. Menu names may differ slightly between XAMPP versions.

Typical local phpMyAdmin address:
`http://localhost/phpmyadmin/`

Typical command-line launch from XAMPP:
`C:\\xampp\\mysql\\bin\\mysql.exe -u root -p`

On a default XAMPP installation, the local `root` account may have no password. If prompted, follow the credentials configured on your own installation. Do not change account security settings just to match this example.

## Important safety rules
- Work only in your local training environment.
- Never run practice scripts against a real or shared production database.
- Do not put database passwords in Git, screenshots, or shared notes.
- Do not use `DROP DATABASE` or `DROP TABLE` casually. A destructive reset script is deliberately not included.
- Back up anything important before experimenting with database structure.

## Suggested repository location
`practice/Week 4/`

## Week 4 completion evidence
By the end of the week, aim to have:
- Confirmed that the local MySQL server works.
- Created and queried a practice database.
- Used INSERT, SELECT, UPDATE, and DELETE safely on sample data.
- Explained primary keys, foreign keys, and common constraints.
- Drawn or described the SPMS entity relationships.
- Created the proposed SPMS database schema and verified its tables and relationships.

The schema is a learning foundation. Authentication, password hashing, application integration, authorization, and production hardening are later topics.
