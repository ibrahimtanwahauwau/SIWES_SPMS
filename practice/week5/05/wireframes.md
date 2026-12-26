# SPMS Low-Fidelity Wireframes

These text sketches define tasks and information hierarchy, not final styling. Align all fields with the approved data dictionary.

## 1. Login — Student/Administrator
```text
+----------------------------------------------+
| SPMS                                         |
| Sign in                                      |
| Account identifier [____________________]   |
| Password            [____________________]   |
| [ Sign in ]                                  |
| Generic error feedback                       |
+----------------------------------------------+
```
Goal: authenticate. Verify credentials server-side; generic failure; regenerate session ID after login.

## 2. Student profile
```text
+----------------------------------------------+
| SPMS                         [Sign out]      |
| My Profile                                   |
| Matric number: [read-only]                   |
| Name:          [approved value]               |
| Department:    [approved value]               |
| Programme:     [approved value]               |
| [Edit permitted details]                     |
+----------------------------------------------+
```
Server derives student identity from session; never trust a supplied student ID.

## 3. Edit profile
```text
+----------------------------------------------+
| Edit permitted details                       |
| Approved field [________________________]    |
| [Save changes] [Cancel]                      |
| Field-specific validation feedback           |
+----------------------------------------------+
```
Allow-list editable fields and validate on server. Never accept role/status changes from this form.

## 4. Admin search
```text
+----------------------------------------------+
| Student records                              |
| Search approved identifier/name [________]   |
| [Search]                                     |
| Results: ID | Student | Department | Review  |
+----------------------------------------------+
```
Check admin permission on every request; parameterize search values; limit personal data displayed.

## 5. Admin record review
```text
+----------------------------------------------+
| Student record                               |
| Approved profile fields and values           |
| [Edit] only when permission allows           |
| [Back to results]                            |
+----------------------------------------------+
```
Recheck permission server-side for the selected record.

## Review
Which fields can each role see? What happens when a session expires? What feedback appears after invalid input or denied access?
