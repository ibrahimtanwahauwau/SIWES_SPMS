
# SIWES Student Profile Management System (SPMS)
# Repository Structure and Organization

## 1. Introduction

This document is the authoritative reference for the organization of the **SIWES_SPMS** repository. It describes the repository's current learning and documentation structure, defines the proposed structure for the application, explains the responsibility of each major directory, and records the organizational and security principles that will guide implementation.

The repository has two related but distinct purposes:

1. **Practice and learning:** The `practice/` directory preserves the staged exercises completed during the preparation period.
2. **Application development:** The application directories will contain the source code, database scripts, tests, and supporting resources for the Student Profile Management System.

The distinction between the current repository and the proposed application structure is important. A directory shown as *proposed* is a target for a later development stage; its appearance in this document does not mean it already exists.

This document should be updated whenever the agreed repository structure or implementation approach changes.

## 2. Project Technology and Tools

### 2.1 Application Technologies

The agreed application stack is deliberately lightweight:

| Technology | Intended Responsibility |
|---|---|
| HTML5 | Page structure and accessible content |
| CSS3 | Hand-written page styling, layout, and responsive presentation |
| Vanilla JavaScript | Browser-side interactions and progressive form validation |
| PHP | Server-side application logic and request handling |
| MySQL | Relational data storage |
| SQL | Database definition, queries, and data manipulation |

The project will use **pure CSS3** and **vanilla JavaScript**.

The following technologies are outside the agreed application stack unless the project scope is formally revised:

- Bootstrap and Tailwind CSS
- jQuery
- React, Vue, Angular, or other frontend frameworks
- JavaScript frameworks, bundlers, or build systems

This keeps the application focused on the underlying web technologies being studied.

### 2.2 Development and Supporting Tools

| Tool | Purpose |
|---|---|
| XAMPP | Local Apache, PHP, and MySQL development environment |
| phpMyAdmin | Local database administration and inspection |
| Visual Studio Code | Source-code and documentation editor |
| Git | Version control |
| GitHub | Remote repository hosting and collaboration |
| PlantUML | Text-based UML diagrams |
| Mermaid | Diagrams embedded in Markdown documentation |
| diagrams.net (Draw.io) | Visual creation and editing of diagrams and wireframes |

PlantUML, Mermaid, and Draw.io are documentation and design tools. They are not runtime dependencies of the SPMS application.

## 3. Current Repository Structure

The repository currently contains the learning materials and project documentation prepared before full application implementation.

The practice directory uses the established `W1` through `W5` week names and the existing day-folder names. Preserve those names when adding or updating practice materials.

The following is the intended high-level view of the current baseline. It is a guide; the actual contents of each week should remain as they are in the repository.

```text
SIWES_SPMS/
│
├── .git/
│
├── practice/
│   ├── W1/
│   │   ├── day1/
│   │   ├── day2/
│   │   ├── day3/
│   │   ├── day4/
│   │   └── day5/
│   │
│   ├── W2/
│   ├── W3/
│   ├── W4/
│   └── W5/
│
├── docs/
│   ├── dev_env.md
│   ├── repo_structure.md
│   └── system-design/
│       ├── README.md
│       ├── use-case-diagram.puml
│       ├── use-case-description.md
│       ├── workflows.md
│       ├── sitemap.md
│       ├── design-decisions.md
│       └── wireframes/
│
├── .gitignore
├── LICENSE
└── README.md
```

Some entries may be added as the project progresses. In particular, the `docs/system-design/` directory should contain the design package when it has been extracted into the repository.

### 3.1 Current Top-Level Directories and Files

- **`.git/`** — Git's internal metadata. Git creates and maintains this directory; do not edit its contents manually.
- **`practice/`** — Weekly learning exercises and supporting notes. These materials document the preparation work and should remain separate from the application source code.
- **`docs/`** — Project documentation, including development-environment instructions, this repository reference, and system-design artefacts.
- **`.gitignore`** — Specifies files and directories that Git should not track.
- **`LICENSE`** — States the terms under which the repository's code and other covered material may be used.
- **`README.md`** — The repository's entry-point document. It should explain the project, its purpose, current status, and how to get started.

### 3.2 Practice-Week Organization

The practice weeks provide a staged foundation for implementation:

- **W1:** Git, repository organization, and development-environment foundations.
- **W2:** Foundational web development and related application concepts.
- **W3:** PHP fundamentals, forms, and HTTP request handling.
- **W4:** Relational database concepts, SQL, and database operations.
- **W5:** Requirements engineering and system-design preparation.

The detailed scope and exercises for each week belong in that week's own files. Do not duplicate all weekly instructions in this repository overview.

## 4. Proposed Application Repository Structure

The following is the proposed target structure for the application-development stage.

Directories and files should be introduced progressively when their responsibilities are needed; they should not all be created as empty placeholders merely to match the diagram.

```text
SIWES_SPMS/
│
├── .git/
│
├── practice/
│   ├── W1/
│   ├── W2/
│   ├── W3/
│   ├── W4/
│   └── W5/
│
├── docs/
│   ├── development environment.md
│   ├── repository structure.md
│   └── system-design/
│       ├── README.md
│       ├── use-case-diagram.puml
│       ├── use-case-description.md
│       ├── workflows.md
│       ├── sitemap.md
│       ├── design-decisions.md
│       └── wireframes/
│           ├── README.md
│           ├── login.drawio
│           ├── registration.drawio
│           ├── student-dashboard.drawio
│           ├── student-profile.drawio
│           └── admin-dashboard.drawio
│
├── config/
│   ├── .htaccess
│   ├── config.example.php
│   └── config.php                 # Local only; do not commit
│
├── database/
│   ├── .htaccess
│   ├── schema.sql
│   ├── seed.sql
│   └── migrations/
│
├── includes/
│   ├── .htaccess
│   ├── bootstrap.php
│   ├── db.php
│   ├── helpers.php
│   ├── validators.php
│   ├── auth.php
│   ├── csrf.php
│   ├── repositories/
│   │   ├── student-repository.php
│   │   └── user-repository.php
│   └── templates/
│       ├── header.php
│       ├── navigation.php
│       ├── flash-messages.php
│       └── footer.php
│
├── public/
│   ├── index.php
│   ├── register.php
│   ├── login.php
│   ├── logout.php
│   │
│   ├── student/
│   │   ├── dashboard.php
│   │   ├── profile.php
│   │   └── edit-profile.php
│   │
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── students.php
│   │   ├── student.php
│   │   ├── add-student.php
│   │   └── edit-student.php
│   │
│   └── assets/
│       ├── css/
│       │   ├── style.css
│       │   ├── layout.css
│       │   ├── components.css
│       │   └── responsive.css
│       │
│       ├── js/
│       │   ├── main.js
│       │   └── form-validation.js
│       │
│       └── images/
│
├── scripts/
│   ├── .htaccess
│   ├── db-test.php
│   └── create-admin.php
│
├── tests/
│   ├── manual-test-plan.md
│   ├── test-cases.md
│   └── defect-log.md
│
├── .gitignore
├── LICENSE
└── README.md
```

### Important Status Note

This is a **proposed target**, not a statement that every listed directory or file already exists.

The structure may be adjusted as requirements are confirmed and implementation reveals a genuine need. Avoid creating unnecessary abstractions or files before their purpose is clear.

The `public/` directory is intended to be the web server's document root for the application. Configuration, database scripts, reusable PHP code, and other internal resources should remain outside the publicly served directory wherever the local Apache configuration permits.

## 5. Responsibilities of the Proposed Application Directories

### 5.1 `config/`

Contains application configuration, such as database connection settings and environment-specific options.

- `config.example.php` is a safe template that can be committed.
- `config.php` contains local settings and secrets and must not be committed.
- Access restrictions such as `.htaccess` may provide an additional safeguard when Apache is configured to honor them.

The application should load configuration through a controlled bootstrap process rather than repeating connection details across pages.

### 5.2 `database/`

Contains SQL files used to create and maintain the database.

- `schema.sql` defines the agreed database structure.
- `seed.sql` may insert fictional demonstration or test data.
- `migrations/` stores controlled database changes as the schema evolves.

The Week 4 practice schema is a learning-stage schema. It currently covers entities such as departments, programmes, and students; it does not by itself constitute the complete authentication and authorization design.

The final application schema must be reviewed against the approved requirements before implementation.

### 5.3 `includes/`

Contains reusable PHP code that should not be duplicated across page files.

- `bootstrap.php` initializes the application.
- `db.php` provides the database connection.
- `helpers.php` contains general-purpose helper functions.
- `validators.php` contains server-side input validation.
- `auth.php` provides authentication and authorization helpers.
- `csrf.php` supports cross-site request forgery protection.
- `repositories/` contains database-access functions organized around application entities.
- `templates/` contains reusable page sections such as headers, navigation, messages, and footers.

These files should not be directly accessible through the browser.

### 5.4 `public/`

Contains the pages and static assets that the browser is allowed to request.

- The root pages provide the public welcome, registration, login, and logout endpoints.
- `student/` contains pages for authenticated student functions.
- `admin/` contains pages for authorized administrative functions.
- `assets/css/` contains the project's hand-written CSS.
- `assets/js/` contains vanilla JavaScript.
- `assets/images/` contains approved static image assets.

A logout endpoint performs an action; it is not normally a content page.

Similarly, deleting a student record is an operation initiated from an authorized management interface and protected by confirmation and server-side checks.

### 5.5 `scripts/`

Contains controlled maintenance or setup scripts, for example a database connectivity check or an initial administrator-account creation utility.

Scripts that can modify data or create privileged accounts must be protected from public access.

An initial administrator-creation script should be run only through a controlled setup procedure and then disabled or removed from public reach.

### 5.6 `tests/`

Contains the manual test plan, test cases, and defect log.

Test documentation should cover normal use, invalid input, access-control boundaries, and failure cases.

Use fictional test records rather than real student personal information.

### 5.7 `docs/system-design/`

Contains design artefacts that explain the intended system before and during implementation:

- Use-case diagram and descriptions
- Workflows
- Sitemap
- Design decisions
- Editable Draw.io wireframes

These artefacts should be updated when an approved requirement or interface decision changes.

## 6. Relationship Between System Design and Application Structure

System-design documents describe the intended behaviour and organization of the system. The application directories provide the implementation of those decisions.

For example:

| Design Artefact | How It Informs Implementation |
|---|---|
| Use-case diagram and descriptions | Identifies actors, permissions, and system capabilities |
| Workflows | Defines the sequence of actions and validation or decision points |
| Sitemap | Identifies the pages and protected application areas |
| Wireframes | Guides page layout and interface components |
| Design decisions | Records important choices and their rationale |
| Data dictionary and database design, where documented | Guides table, column, relationship, and validation design |

The design documents are not substitutes for requirements approval or security review.

If an implementation decision conflicts with an approved requirement, resolve the discrepancy and update the relevant documentation.

## 7. Repository Organization Principles

The following principles should guide repository changes:

1. **Separation of concerns:** Keep practice materials, documentation, application code, database scripts, and tests in their appropriate locations.
2. **Clear naming:** Use descriptive, consistent file and directory names. Preserve the established `W1`–`W5` practice names and existing day-folder names.
3. **Avoid duplication:** Place shared PHP logic and reusable page sections in common files.
4. **Incremental development:** Add directories and files when they have a defined role in the implementation.
5. **Documentation:** Update relevant documentation when a structural or design decision changes.
6. **Version control:** Commit source code and useful project documentation; exclude local secrets, generated files, and private data.
7. **Security by design:** Keep sensitive configuration and internal resources outside the public web root where possible.
8. **Maintainability:** Prefer straightforward, readable code and a structure that the project team can understand and maintain.

## 8. Implementation Sequence After the Preparation Weeks

The application should be developed in a controlled sequence. The exact task breakdown can be recorded in issues or milestones as work begins.

1. **Review and approve requirements.** Resolve outstanding questions about users, roles, registration, student records, and permitted actions.
2. **Review the system design.** Confirm the use cases, workflows, sitemap, wireframes, and design decisions.
3. **Finalize the data model.** Reconcile the Week 4 practice schema with the approved application requirements, including account, role, and session-related needs.
4. **Create the application skeleton.** Introduce the agreed directories and initial page structure.
5. **Configure the environment and database connection.** Keep local secrets out of version control and verify database connectivity.
6. **Build shared foundations.** Implement bootstrap logic, database access, validation, helpers, templates, and error handling.
7. **Implement authentication.** Build registration and login according to the approved policy, with secure password handling and session management.
8. **Implement authorization.** Enforce student and administrator permissions on the server for every protected operation.
9. **Implement student functions.** Add the dashboard, profile viewing, and permitted profile updates.
10. **Implement administrative functions.** Add student listing, detail viewing, creation, editing, and any approved record-status or deletion operation.
11. **Test and harden the application.** Execute test cases, resolve defects, and review security controls.
12. **Prepare project handover documentation.** Document installation, configuration, database setup, user roles, and known limitations.

Do not begin by building every page independently. Establish and test the shared application foundations first.

## 9. Development Environment and Local Access

The current local project directory is:

```text
C:\xampp\htdocs\SIWES_SPMS
```

If Apache serves the project from the standard XAMPP `htdocs` directory and the proposed `public/` directory is used as the application entry point, the local application URL would be:

```text
http://localhost/SIWES_SPMS/public/
```

This URL is conditional on the actual Apache document-root and project configuration.

A later virtual-host configuration could provide a cleaner local address.

The development-environment document should remain the detailed reference for installing, starting, and configuring the tools.

## 10. Git Tracking and `.gitignore`

The repository should track source code, SQL schema files, safe example configuration, documentation, tests, and other materials required for collaboration.

It should not track local secrets, personal configuration, logs, temporary files, or private user uploads.

A baseline `.gitignore` may include:

```gitignore
# Local secrets and configuration
/config/config.php
.env
.env.*

# Logs and temporary files
*.log
tmp/
temp/

# Local database exports and backups
*.sql.gz
*.bak

# User-uploaded/private files, if uploads are implemented
/public/uploads/

# Editor and operating-system files
.vscode/
.idea/
.DS_Store
Thumbs.db
desktop.ini
```

Review this file against the actual repository before adopting it.

For example, if the team intentionally shares selected VS Code workspace settings, adjust the `.vscode/` rule accordingly.

Do not ignore `schema.sql` or other SQL source files that are part of the project.

Keep real credentials out of committed files even when a local configuration file is ignored.

## 11. Security and Data-Handling Principles

Security requirements must be applied in the implementation, not treated as documentation alone.

- **Database access:** Use PDO or an equivalent supported database interface with prepared statements for queries that include user input.
- **Password storage:** Store password hashes using PHP's password-hashing functions, such as `password_hash()`, and verify them with `password_verify()`. Never store plaintext passwords.
- **Session management:** Use secure session settings and regenerate the session identifier after successful authentication.
- **Authentication:** Verify that a user is signed in before allowing access to protected pages or operations.
- **Authorization:** Check the user's role and permissions on the server for every protected request. Hiding a link or button is not an authorization control.
- **Record ownership:** Ensure students can access or update only the records they are permitted to manage.
- **CSRF protection:** Protect state-changing requests with validated anti-CSRF tokens.
- **Output encoding:** Escape untrusted data before displaying it in HTML to reduce cross-site scripting risk.
- **Input validation:** Validate data on the server even when browser-side JavaScript validation is also present.
- **Error handling:** Do not expose passwords, database credentials, stack traces, or sensitive internal details to users.
- **Test data:** Use fictional records during development and testing. Do not place real student personal information in public commits or sample data.
- **File uploads:** If profile-photo uploads are approved, validate file type and size, generate safe server-side filenames, restrict storage and execution, and prevent users from supplying executable content.
- **Internal resources:** Prevent direct public access to configuration, database scripts, reusable include files, and maintenance scripts. Apache access rules are useful only when the server is configured to apply them; do not rely on `.htaccess` files as the only security boundary.

## 12. Decisions to Confirm Before Full Implementation

The following requirements should be explicitly agreed and documented before the corresponding features are built:

1. **Student profile fields:** Which personal, academic, and placement details must be stored?
2. **Student editing permissions:** Which fields may a student update, and which are administrator-controlled?
3. **Registration policy:** Can students register themselves, or are accounts created by an administrator?
4. **Administrator provisioning:** How is the first administrator account created, and who may create additional administrators?
5. **Student record creation:** Does creating a student record also create a login account, or are these separate operations?
6. **Administrative permissions:** Will all administrators have the same permissions, or will there be distinct roles?
7. **Record removal:** Should a student record be deleted permanently, deactivated, or archived?
8. **Login identifier:** Will users sign in with a matriculation number, email address, username, or another approved identifier?
9. **Profile photographs:** Are uploads required? If so, what formats, size limits, and access rules apply?

These are requirements decisions, not details to assume during coding.

Record each approved decision in the relevant design documentation.

## 13. Future Documentation

As the project develops, the `docs/` directory may be expanded with documents such as:

- Requirements specification
- Data dictionary and database design
- Application architecture
- Installation and setup guide
- User guide
- Administrator guide
- Testing and security notes
- Deployment and maintenance guide

Create each document when it has meaningful content and an agreed purpose.

Avoid maintaining multiple documents that make conflicting claims about the same decision.

## 14. Maintaining This Document

Update this file when:

- A top-level directory is added, removed, or repurposed.
- The application architecture or technology stack changes.
- The location of configuration, database, or public resources changes.
- A significant design decision changes the repository organization.
- The proposed structure becomes the actual implemented structure.

When updating the tree, distinguish clearly between existing items and future proposals.

Keep the document consistent with the actual repository rather than allowing it to become an outdated idealized structure.

## 15. Conclusion

The SIWES_SPMS repository is organized to preserve the project's learning work while providing a clear path toward a maintainable student profile management application.

The `practice/` directory records the preparation weeks, `docs/` explains the environment and system design, and the proposed application directories separate public pages, reusable PHP code, configuration, database resources, scripts, and tests.

The structure is a guide for disciplined development, not an end in itself.

The implementation should follow approved requirements, remain understandable to the project team, and apply security controls consistently from the beginning.