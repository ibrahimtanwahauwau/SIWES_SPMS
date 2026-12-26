# Day 3 — Use Cases and Workflow Modelling

## Purpose and objectives
Use cases describe how an external actor achieves a goal with SPMS. Workflows show steps, decisions and exception paths. Identify actors, define system boundaries, specify flows and check requirement coverage.

## Concepts
An actor is an external role (Student, Administrator), not a database table or internal PHP module. A use case is a goal such as Sign in, View own profile or Search records—not merely a button or page.

A specification should include ID/name, primary actor, goal, trigger, preconditions, main success flow, alternate flows, exceptions, postconditions and related requirements.

- Main flow: normal successful path.
- Alternate flow: legitimate variation.
- Exception flow: failure or denied condition.

Authorization failures, expired sessions and missing records must be modelled explicitly.

## Diagram tools
The `.mmd` files contain Mermaid source. Preview in VS Code with a Mermaid extension or paste into Mermaid Live Editor. `flowchart` syntax uses process boxes and decision diamonds; label each decision branch. diagrams.net is an alternative for polished diagrams.

## Coverage
Every Must-have FR should map to one or more use cases. Every use case should trace to an approved requirement or objective. Written specifications and diagrams must agree.

## Practical work
1. Review `use-case-catalogue.csv`.
2. Expand `use-case-specifications.md` with alternate and exception paths.
3. Preview and correct `use-case-diagram.mmd` and `workflows.mmd`.
4. Add missing use cases for uncovered Must requirements.
5. Ask a colleague to walk through student profile viewing and administrator search.

## Verification/common mistakes
Check unique IDs, actors, pre/postconditions, failure paths and authorization. Avoid treating UI controls as goals, omitting exceptions, or depicting internal components as actors.

## Review
1. Define actor.
2. Alternate vs exception flow?
3. Why is authorization server-side?
4. Why model goals rather than buttons?
5. How does traceability reveal missing use cases?

## Deliverables
- [ ] Catalogue and specifications
- [ ] Reviewed Mermaid diagrams
- [ ] Requirement links
- [ ] Uncovered requirements/questions recorded

## Git
Review changes and stage `practice/Week\ 5/Day\ 3`; commit only reviewed files.
