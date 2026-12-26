# Day 1 — Project Initiation, Problem Definition and Scope

## Purpose
Establish why SPMS is needed, who it serves, what the first release includes and what constraints apply. Initiation prevents coding against different assumptions.

## Learning objectives
- Define a problem before proposing technology.
- Identify stakeholders and their interests.
- Write measurable objectives.
- Define scope, exclusions, assumptions and constraints.
- Record risks with owners and responses.

## 1. Problem definition
A problem statement describes the current difficulty, affected people and impact. Avoid starting with “we need a PHP website”; that is a proposed solution, not the problem.

Illustrative statement: “Student information may be maintained across separate files or paper records, making it difficult for authorised staff to find, update and review consistent profile information.” Validate whether this reflects the actual process; do not present it as an established fact without evidence.

Ask: Who experiences the problem? What task is difficult? When does it happen? What is the impact? What evidence supports the claim?

## 2. Stakeholders
Stakeholders may include students, records staff, administrators, supervisors and developers. Record each role's goals, influence, information needs and engagement approach. Do not assume student and administrator needs are identical.

## 3. Objectives
Objectives describe observable outcomes. “Build a good system” is vague. Better examples: an authenticated student can view their own profile; an authorised administrator can search permitted records. Define acceptance measures later.

## 4. Scope
- In scope: capabilities planned for the first release.
- Out of scope: deliberately deferred capabilities.
- Assumptions: conditions believed true for planning.
- Constraints: limits such as time, equipment, skills or hosting.
- Dependencies: prerequisites that must be available.

Use `scope-statement.md`. Exclude unrelated systems such as payments, examinations or a full learning management system unless formally approved.

## 5. Risk management
A risk is an uncertain event that may affect the project; an issue has already occurred. Rate likelihood and impact consistently. Every important risk needs an owner and response.

## Tools
VS Code edits Markdown; Calc/Excel edits CSV registers (keep headers, unique IDs and UTF-8); stakeholder interviews validate real workflows; Git records reviewed changes.

## Practical work
1. Complete `project-brief.md`.
2. Replace illustrative stakeholder entries in `stakeholder-register.csv`.
3. Complete `scope-statement.md`, including exclusions.
4. Add at least three project-specific risks to `risk-register.csv`.
5. Ask a colleague to challenge the scope and identify a missing assumption.

## Verification
Objectives are observable; facts are distinguished from assumptions; scope has exclusions; risks have owners and responses.

## Common mistakes
Starting with technology; vague objectives; treating every idea as in-scope; recording risks without responses; storing unnecessary personal details in planning files.

## Review
1. Why validate a problem before selecting a technology?
2. How does a stakeholder differ from an end user?
3. Explain scope creep with an SPMS example.
4. Distinguish an assumption from a constraint.
5. Why does a risk need an owner?

## Deliverables
- [ ] Project brief
- [ ] Stakeholder register
- [ ] Scope statement
- [ ] Risk register
- [ ] Unresolved questions for stakeholders

## Git
From repository root: `git status`, `git diff --check`, review files, then `git add practice/Week\ 5/Day\ 1` and commit with a descriptive message.
