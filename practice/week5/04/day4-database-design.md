# Day 4 — Data Dictionary and Database Design Documentation

## Purpose and objectives
Document the information SPMS needs and how records relate. Learn entities, attributes, keys, cardinality, data dictionaries and basic normalization. **This is inspection and documentation, not permission to replace the Week 4 database.**

## 1. Data concepts
An entity is a thing represented in the database (Student, Department). An attribute is a property (matriculation number). A row is one entity instance.

## 2. Keys and relationships
- Primary key (PK): uniquely identifies a row.
- Foreign key (FK): references a key in another table.
- One-to-many: one department may relate to many students.
- Many-to-many: often represented with a junction table.
Choose cardinality based on actual institutional rules, not guesswork.

## 3. Data dictionary
For every field record entity, name, meaning, suggested SQL type, mandatory status, key/constraints, viewers, editors and source. Keep naming consistent across requirements, SQL and PHP.

## 4. Normalization and integrity
Store each fact in an appropriate place; avoid repeating groups; use stable identifiers and foreign keys. Constraints may include NOT NULL, UNIQUE, PRIMARY KEY and FOREIGN KEY where justified.

## 5. Credentials and privacy
Keep account credentials separate from profile data. Store password hashes only. Minimise personal data and restrict access. Use synthetic records in development.

## 6. Reconcile the real Week 4 schema
Open phpMyAdmin, select the existing database, inspect Structure for tables/columns/indexes, record the actual schema, compare it with this illustrative ERD and complete `database-design-review.md`. Do not run DROP DATABASE, DROP TABLE or destructive reset scripts to force a match. A migration needs a separate design, review and backup plan.

## Tools
phpMyAdmin Structure tab or MySQL Workbench to inspect; Calc/Excel to filter dictionary; Mermaid preview for ERD. Do not execute unfamiliar SQL.

## Practical work
1. Inspect the real Week 4 schema.
2. Record actual names and types in the review document.
3. Update the dictionary to reflect approved requirements.
4. Preview the ERD and identify keys/cardinality.
5. Record differences and decisions without changing the database.

## Verification/common mistakes
Every required field has a definition/source; keys and relationships are coherent; credentials are separate; differences are documented. Avoid assuming the sample model matches the actual schema or replacing it without a migration plan.

## Review
1. Purpose of PK and FK?
2. Explain one-to-many.
3. Why separate account credentials?
4. What is an update anomaly?
5. Why inspect Week 4 before planning migration?

## Deliverables
- [ ] Actual schema inventory
- [ ] Reviewed data dictionary and ERD
- [ ] Completed schema comparison
- [ ] Proposed changes documented only; no destructive SQL

## Git
Review and stage `practice/Week\ 5/Day\ 4`; commit reviewed documentation.
