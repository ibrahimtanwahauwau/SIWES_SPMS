# Day 5 — System Architecture, Wireframes and Implementation Blueprint

## Purpose and objectives
Connect requirements, data and workflows to a high-level technical structure. Plan the browser, Apache, PHP modules and MySQL responsibilities; sketch key screens; sequence implementation for Week 6.

## 1. Architecture
Architecture describes major components and their responsibilities. The proposed flow is Browser → Apache (XAMPP) → PHP application → MySQL. PHP handles requests, validation, authentication, authorization and business rules. Data access uses parameterized queries. The browser is not a trusted security boundary.

## 2. Separation of concerns
Separate presentation, request handling, validation, authorization, business logic, data access and configuration. Do not expose database credentials in public files or commit real secrets.

## 3. Wireframes
A wireframe is a low-fidelity layout focused on task and information hierarchy, not colours. Review login, student profile, edit profile, admin search and admin record review. For each, identify actor, goal, data, actions, feedback and restrictions.

## 4. Module mapping
Complete `module-requirement-map.csv`. Each Must-have requirement needs a responsible module and planned test.

## 5. Implementation sequence
A sensible dependency order is schema/configuration; shared helpers/data access; authentication/session; authorization; student profile; permitted updates; admin search/review; security/regression tests; documentation. Adjust after schema review.

## 6. Test strategy
Positive tests prove allowed tasks work. Negative tests prove invalid inputs are rejected. Authorization tests prove roles/ownership are enforced. Security tests cover SQL injection resistance, safe output and session invalidation. Regression tests ensure changes do not break existing behaviour.

## Tools
Mermaid preview or diagrams.net for architecture; paper, Penpot or Figma for wireframes; Calc/Excel for module mapping; VS Code for documents; Git for review.

## Practical work
1. Preview `architecture.mmd`.
2. Sketch all five wireframes.
3. Complete the module-requirement map.
4. Review the implementation blueprint and dependencies.
5. Trace a Must-have requirement across all Week 5 artefacts.
6. List approvals needed before Week 6.

## Verification/common mistakes
Architecture shows responsibilities; authorization is server-side; wireframes match requirements; Must requirements map to modules/tests; dependencies are respected. Avoid technology-only diagrams, UI-only authorization and untested implementation plans.

## Review
1. What does architecture communicate?
2. Why separate data access from presentation?
3. Why is hiding an admin link not authorization?
4. Positive vs negative test?
5. Why resolve schema before database coding?

## Deliverables
- [ ] Architecture
- [ ] Wireframes
- [ ] Module-requirement map
- [ ] Implementation blueprint
- [ ] Cross-document consistency review
- [ ] Week 6 entry checklist

## Git
Review and stage `practice/Week\ 5/Day\ 5`; commit reviewed files.
