# SPMS Use-Case Specifications

## UC-01 — Sign in
Actor: Student or Administrator. Preconditions: active account; sign-in page available. Main flow: enter credentials; server validates input; retrieves account with parameterized query; verifies password hash; creates session and regenerates session ID; redirects according to role. Alternate: missing fields produce validation feedback. Exception: invalid credentials/inactive account produce generic failure. Postcondition: authenticated session only after successful verification. Requirements: FR-01, FR-02, NFR-01, NFR-02.

## UC-02 — View own profile
Actor: Student. Preconditions: authenticated session and linked student record. Main flow: request profile; server checks session and ownership; retrieves permitted fields; safely encodes output. Exceptions: expired session, denied access or missing linked record. Postcondition: no data changed. Requirements: FR-03, NFR-02, NFR-04.

## UC-03 — Update permitted details
Actor: Student. Preconditions: authenticated; editable fields approved. Main flow: load form; submit changes; server validates and authorizes every field; save using parameterized query; show confirmation. Alternate: invalid data is rejected without saving. Exception: expired session/database failure returns safe error. Postcondition: only approved fields changed. Requirements: FR-04, NFR-02, NFR-03, NFR-07.

## UC-04 — Search records
Actor: Administrator. Preconditions: authenticated and authorized. Main flow: submit approved search term; server checks permission and validates; parameterized search runs; permitted results display. Exceptions: denied permission or no matches. Postcondition: no record changed. Requirements: FR-05, NFR-02, NFR-03.

## UC-05 — Review record
Actor: Administrator. Preconditions: permission to view selected record. Main flow: select result; server rechecks permission; permitted fields display. Exceptions: record missing or access denied. Postcondition: no record changed. Requirements: FR-06, NFR-02, NFR-04.

## UC-06 — Sign out
Actor: Authenticated user. Preconditions: active session. Main flow: request logout; invalidate session data/cookie as appropriate; redirect to public page. Alternate: expired session returns to sign-in. Postcondition: protected pages require authentication. Requirement: FR-07.

## Decisions requiring stakeholder confirmation
Account creation/deactivation, admin permission boundaries and which profile fields may be edited are policy decisions; developers must not invent them.
