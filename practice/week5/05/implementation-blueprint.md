# SPMS Implementation Blueprint — Week 6 Entry Plan

## Objective
Build the approved first-release SPMS in the existing Windows/XAMPP/PHP/MySQL environment. This is a plan; Week 5 does not implement the application.

## Entry conditions
- [ ] Brief and scope reviewed.
- [ ] Must-have requirements approved or assigned for resolution.
- [ ] Role and ownership rules agreed.
- [ ] Actual Week 4 schema inspected and reconciled.
- [ ] Data dictionary reviewed.
- [ ] Development environment works.
- [ ] Repository structure and `.gitignore` reviewed.
- [ ] Synthetic test data prepared.

## Proposed sequence
| Step | Work package | Dependency | Completion evidence |
|---|---|---|---|
| 1 | Confirm schema and configuration | Week 4 review | Approved schema/config notes |
| 2 | Set up folders and shared helpers | 1 | Consistent includes/output helper |
| 3 | Database connection/data access | 1–2 | Connection and parameterized query test |
| 4 | Authentication/session lifecycle | 2–3 | Valid/invalid login and logout tests |
| 5 | Server-side authorization | 4 | Student/admin access tests |
| 6 | Student profile view | 3–5 | Student sees own permitted fields |
| 7 | Permitted profile update | 3–6 | Valid saves; invalid does not |
| 8 | Admin search and record review | 3–5 | Admin-only search and review tests |
| 9 | Security/regression/usability tests | 4–8 | Test evidence and defect log |
| 10 | Documentation and review | 1–9 | User guidance and supervisor review |

## Suggested module boundaries
Configuration; public entry points/assets; shared includes/helpers; authentication; authorization; student functions; admin functions; database scripts/docs. Follow the repository structure already agreed—avoid duplicate competing layouts.

## Test outline
| Test ID | Scenario | Expected result |
|---|---|---|
| TC-AUTH-01 | Valid active credentials | Correct authenticated page |
| TC-AUTH-02 | Invalid credentials | Generic error, no session |
| TC-AUTH-03 | Logout then protected page | Sign-in required |
| TC-PROFILE-01 | Student views own profile | Own permitted record only |
| TC-PROFILE-02 | Valid permitted update | Saved and confirmed |
| TC-SEC-02 | Student requests another record | Denied, no data disclosed |
| TC-SEC-03 | SQL metacharacters in input | Query structure remains safe |
| TC-ADMIN-01 | Authorized admin search | Permitted records only |
| TC-ADMIN-02 | Student requests admin endpoint | Server denies access |

## Defect and decision tracking
Record reproduction steps, expected/actual result, severity, environment and status. Record decisions with rationale, reviewer, date and affected artefacts.

## Definition of done
A page loading is not enough. The requirement must be met, permissions enforced, invalid input handled safely, tests passed and code reviewed.

## Week 6 kickoff
- [ ] Check consistency across all Week 5 documents.
- [ ] Resolve high-impact open questions.
- [ ] Confirm schema/migration plan.
- [ ] Agree owners and branch/PR workflow.
- [ ] Start with the first dependency.
