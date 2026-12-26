# SPMS Sitemap

## 1. Purpose

The sitemap shows the proposed page hierarchy and how the pages are grouped. It does not describe the detailed steps users take within a process.

## 2. Proposed system sitemap

```mermaid
flowchart TD
    A["SPMS"]

    A --> P["Public"]
    A --> S["Student"]
    A --> AD["Admin"]

    P --> P1["Home"]
    P --> P2["Registration"]
    P --> P3["Login"]

    S --> S1["Dashboard"]
    S1 --> S2["View Profile"]
    S1 --> S3["Update Profile"]
    S1 --> S4["Logout"]

    AD --> AD1["Dashboard"]
    AD1 --> AD2["Manage Students"]
    AD1 --> AD3["Add Student"]

    AD2 --> AD4["View"]
    AD2 --> AD5["Edit"]
    AD2 --> AD6["Delete"]

    AD1 --> AD8["Logout"]
```

## 3. Page inventory

| Page | Access | Purpose |
|---|---|---|
| Home | Public | Introduces SPMS and provides entry points. |
| Student Registration | Public | Allows a student to submit registration details. |
| Login | Public | Authenticates students and administrators. |
| Student Dashboard | Student | Main landing page after student login. |
| View My Profile | Student | Displays the authenticated student's profile. |
| Update My Profile | Student | Allows permitted profile fields to be changed. |
| Admin Dashboard | Administrator | Main landing page after administrator login. |
| Student Records | Administrator | Lists student records. |
| View Student Details | Administrator | Displays a selected student's record. |
| Add Student | Administrator | Adds a student record. |
| Edit Student Record | Administrator | Updates an existing student record. |
| Delete Student Record | Administrator | Initiates a confirmed deletion. |

## 4. Navigation and access rules

1. Public pages must be accessible without an authenticated session.
2. Student pages require an authenticated student session.
3. Admin pages require an authenticated administrator session.
4. Students may access only their own profile through student-facing pages.
5. Admin-only operations must be protected by server-side authorization checks.
6. Logout ends the current session and redirects the user to a public page.

## 5. Sitemap versus workflow

The sitemap answers **which pages exist and how they are grouped**. A workflow answers **what sequence of steps occurs during an operation**. For example, the sitemap contains the Update My Profile page, while the profile-update workflow explains how a student submits and saves changes.
