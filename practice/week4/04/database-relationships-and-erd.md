# Day 4 — Database Relationships and Entity-Relationship Diagrams

## 1. Learning objectives
You will learn to:
- Identify one-to-one, one-to-many, and many-to-many relationships.
- Read basic ERD notation.
- Identify entities, attributes, primary keys, and foreign keys.
- Resolve a many-to-many relationship using a junction table.
- Describe relationships in the context of the SPMS.

## 2. Entity, attribute, and relationship
- **Entity:** A thing about which the system stores data, such as Student or Department.
- **Attribute:** A property of an entity, such as student email.
- **Relationship:** An association between entities, such as a Department having many Students.
- **Cardinality:** How many instances can participate in a relationship.
- **Optionality:** Whether participation is required or optional.

An ERD (Entity-Relationship Diagram) is a planning model that helps communicate the data structure before tables are implemented.

## 3. Three common relationship types

### One-to-one (1:1)
One record in A is associated with at most one record in B, and vice versa. Example: a student and a separate optional student-preferences record. A 1:1 relationship is usually implemented with a foreign key plus a `UNIQUE` constraint, or by combining tables when appropriate.

### One-to-many (1:M)
One parent record can be associated with many child records, while each child belongs to one parent. Example: one department has many programmes. The foreign key is normally stored on the many/child side.

### Many-to-many (M:N)
Many records in A can relate to many records in B. Example: students can enrol in many courses, and each course can have many students. Relational databases implement this with a junction table, such as `enrolments`, containing foreign keys to both parent tables.

## 4. SPMS relationship examples
A possible SPMS model includes:
- One department has many programmes.
- One programme has many students.
- A student has one account record in a separate authentication table (a possible 1:1 design).
- A student may have many profile-update or audit records in a later extension.

The exact business rules must be confirmed with stakeholders. A database design is not a substitute for requirements gathering.

## 5. Junction table example
For a many-to-many relationship between students and courses:

```sql
CREATE TABLE enrolments (
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at DATE NOT NULL,
    PRIMARY KEY (student_id, course_id),
    FOREIGN KEY (student_id) REFERENCES students(student_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);
```

The composite primary key prevents the same student-course pair from being inserted twice. If students can enrol in the same course more than once across different semesters, the key must include a semester or enrolment identifier.

## 6. Read the proposed ERD
Open `practical/spms-relationships.mmd` in a Mermaid-compatible Markdown previewer, or read the textual relationships in `practical/relationship-notes.txt`.

The diagram is a logical learning model. It shows Department → Programme → Student as one-to-many relationships. It does not yet include login credentials; those require a deliberate security design in a later application phase.

## 7. Practical exercise
Use `notes.txt` to:
- Identify every entity and its primary key.
- Mark the foreign key on the many side.
- Explain the optionality assumptions.
- Propose one many-to-many relationship that might be added to a future university system.

## 8. Review questions
1. Where is the foreign key normally placed in a one-to-many relationship?
2. Why do we need a junction table for many-to-many?
3. What does cardinality describe?
4. Why should optionality and business rules be discussed before implementing tables?
5. How can a 1:1 relationship be enforced?

## 9. Key takeaway
An ERD is a design communication tool. It helps identify entities and relationships before writing SQL, reducing avoidable redesign.
