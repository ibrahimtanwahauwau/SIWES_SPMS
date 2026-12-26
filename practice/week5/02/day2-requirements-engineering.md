# Day 2 — Requirements Engineering

## Purpose and objectives
Requirements describe what SPMS must do and the qualities or constraints it must satisfy. Learn to distinguish functional and non-functional requirements, elicit stakeholder needs, write testable statements, prioritise them and maintain traceability.

## 1. Functional vs non-functional
A functional requirement (FR) states system behaviour: “The system shall allow an authenticated student to view their own profile.” A non-functional requirement (NFR) describes a quality or constraint: “Passwords shall be stored using an approved password-hashing function.”

Avoid vague NFRs such as “fast”, “easy” or “secure” unless a measurable criterion is defined.

## 2. Elicitation methods
- Interview: ask a stakeholder to walk through a task and exceptions.
- Observation: watch the current process with permission.
- Questionnaire: collect comparable responses.
- Document analysis: inspect approved forms and policies.
- Workshop: resolve disagreements collaboratively.

Ask open questions first, then probe: who approves a change? What happens when data is missing?

## 3. Requirement quality
A good requirement is atomic, unambiguous, necessary, feasible, verifiable and traceable. Give every requirement a unique ID, source, priority and verification method. Split compound statements into separate requirements.

## 4. Prioritisation
MoSCoW: Must, Should, Could, Won't have now. Priorities require stakeholder agreement, not developer preference.

## 5. Traceability
`traceability-matrix.csv` connects requirement IDs to stakeholder needs, use cases, design modules and planned tests. Every Must-have requirement should have a design and test path.

## 6. Security and privacy
Specify server-side authentication and authorization, ownership checks, password hashing, parameterized SQL, safe output encoding, data minimisation and synthetic development data.

## Tools
Use Calc/Excel to filter CSV registers; VS Code for the specification; interviews/workshops to resolve ambiguity; Git to track changes.

## Practical work
1. Interview a colleague acting as a student and another as an administrator.
2. Update `requirements-specification.md`.
3. Complete FR and NFR registers with unique IDs and verification methods.
4. Update traceability links.
5. Mark uncertain policy as “Needs clarification”; do not invent it.

## Verification and common mistakes
Check atomicity, testability, priority, security coverage and traceability. Avoid compound requirements, unmeasurable quality words, missing exception paths and untracked changes.

## Review questions
1. FR vs NFR?
2. Why is “user-friendly” hard to test?
3. Give an atomic requirement.
4. What does traceability reveal?
5. Why is client-side validation not enough?

## Deliverables
- [ ] Requirements specification
- [ ] FR and NFR registers
- [ ] Traceability matrix
- [ ] Open questions and stakeholder review

## Git
Review `git status` and `git diff --check`; stage `practice/Week\ 5/Day\ 2`; commit the reviewed files.
