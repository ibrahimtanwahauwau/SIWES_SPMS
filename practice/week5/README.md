# Week 5 — SPMS Project Planning and Design

This week converts the Student Profile Management System (SPMS) idea into an agreed, testable implementation plan. **Do not begin application coding in Week 5; implementation starts in Week 6.**

## Daily sequence
1. Project initiation, problem definition and scope.
2. Requirements engineering.
3. Use cases and workflow modelling.
4. Data dictionary and database design documentation.
5. System architecture, wireframes and implementation blueprint.

## How to work
Extract this ZIP inside the repository's `practice/` folder. Work through each Day folder in order: read its lesson, inspect its artefacts, complete the exercises and record practical work in `notes.txt`. Keep files inside their Day folder. Replace illustrative content with stakeholder-validated decisions.

## Tools
VS Code for Markdown/Mermaid; LibreOffice Calc or Excel for CSV; diagrams.net for diagrams; phpMyAdmin or MySQL Workbench to inspect the existing Week 4 schema. No paid software is required.

## Important safeguards
- The Day 4 ERD is illustrative. Inspect and reconcile the actual Week 4 schema; never drop or overwrite the database to force a match.
- Store password hashes, never plaintext passwords.
- Keep credentials separate from student profile information.
- Enforce authentication, role permissions and record ownership on the server.
- Use synthetic test data and collect only approved personal information.

## Git
From the repository root:
```bash
git status
git switch -c week5-project-planning
git add practice/Week\ 5
git commit -m "Add Week 5 SPMS planning and design materials"
git push -u origin week5-project-planning
```

## Week 5 completion
The project brief, scope, requirements, use cases, workflows, data model, architecture, wireframes and implementation plan should agree. Resolve high-impact questions before Week 6.
