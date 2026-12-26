# SPMS Requirements Specification

Status: working draft; validate with stakeholders.

## Purpose and system context
Describe the current process, proposed system boundary and external dependencies.

## User classes
| Role | Goal | Permitted actions | Restrictions |
|---|---|---|---|
| Student | View/update permitted own details | Sign in, view own profile, submit allowed changes | No access to another student's record |
| Administrator | Maintain authorised records | Search/review within permissions | Must authenticate and be authorized |
| System administrator | Manage approved system access | Account/role administration | Separate from ordinary student functions |

## Business rules
1. Protected pages require authentication.
2. Students access only their own record unless an approved permission says otherwise.
3. Authorization is checked on the server for every protected operation.
4. Passwords are never stored or logged in plaintext.
5. Only approved profile fields may be changed.

## Functional and non-functional requirements
See `functional-requirements.csv` and `non-functional-requirements.csv`.

## Data and interfaces
List approved fields, meanings, formats, mandatory status and access rights. Describe browser forms, validation feedback and any approved integrations.

## Acceptance
Each requirement must have a test, inspection or demonstration method.

## Open questions
| ID | Question | Owner | Status |
|---|---|---|---|
| Q-01 | Which fields may students edit? | | Open |
| Q-02 | Can administrators create accounts? | | Open |
| Q-03 | What is the account deactivation process? | | Open |

## Change history
| Version | Change | Reviewer |
|---|---|---|
| 0.1 | Initial working draft | |
