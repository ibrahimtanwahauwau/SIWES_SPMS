# SPMS Database Design Review

The supplied ERD is illustrative. Complete this after inspecting the real Week 4 schema.

## Existing database
- Database name:
- Date inspected:
- Reviewer:
- Actual tables:

## Comparison
| Existing table/column | Proposed field | Match/Difference/Missing/Decision needed | Impact | Action |
|---|---|---|---|---|
| | | | | |

## Relationship review
| Relationship | Existing implementation | Business rule to confirm | Decision |
|---|---|---|---|
| Department—Student | | Can one department contain many students? | |
| Programme—Student | | One or multiple programmes per student? | |
| Student—UserAccount | | Is every student required to have one account? | |

## Privacy and security checklist
- [ ] Every field supports an approved requirement.
- [ ] Viewers and editors are defined.
- [ ] Passwords are hashes only.
- [ ] Foreign keys reference valid keys.
- [ ] Unique constraints reflect real rules.
- [ ] Development uses synthetic data.

## Proposed migrations
Record reason, affected tables, data conversion, backup/rollback, reviewer and approval. Do not execute until reviewed.

## Open questions
| Question | Owner | Status |
|---|---|---|
| | | Open |
