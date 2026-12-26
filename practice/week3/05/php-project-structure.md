# WEEK 3 — DAY 5: PHP PROJECT STRUCTURE, REUSABLE COMPONENTS AND SECURE OUTPUT

**Training:** SIWES Student Profile Management System (SPMS)  
**Week:** 3  
**Day:** 15 of 50 — Final day of Week 3  
**Topic:** PHP Project Structure, Reusable Components and Secure Output

---

## 1. Learning objectives

By the end of this session, you should be able to:

1. Explain why a PHP application should be organized into logical files and directories.
2. Distinguish between `include`, `include_once`, `require`, and `require_once`.
3. Reuse common page components such as headers and footers.
4. Create a shared PHP helper file.
5. Understand the purpose of `__DIR__`.
6. Separate page-specific information from shared layout.
7. Use a reusable output-encoding function.
8. Recognize the difference between validation, output encoding, and database query protection.

## 2. Why project structure matters

A small PHP exercise may begin with all the code in one file. As an application grows, that approach becomes difficult to maintain.

Imagine that six pages each contain the same navigation bar and footer. If the navigation changes, you would need to edit all six pages. This creates duplicated code and increases the chance of inconsistent updates.

A better approach is to place shared components in separate files and reuse them.

Benefits include:

- Less duplicated code.
- Easier maintenance.
- Consistent page layouts.
- Clearer separation of responsibilities.
- Easier testing and debugging.
- A structure that can grow as the application becomes more complex.

## 3. Recommended structure for today's exercise

Create this directory structure:

```text
practice/
└── Week 3/
    └── Day 5/
        ├── php-project-structure.md
        ├── index.php
        └── includes/
            ├── functions.php
            ├── header.php
            └── footer.php
```

The responsibilities are:

| File | Responsibility |
|---|---|
| `index.php` | Page-specific data and content. |
| `includes/functions.php` | Reusable PHP helper functions. |
| `includes/header.php` | Shared HTML document opening, head, navigation and page header. |
| `includes/footer.php` | Shared footer and closing HTML tags. |

This is a learning structure for the exercise. As the SPMS grows, we will introduce additional directories for configuration, application logic, database access, public assets and other responsibilities.

## 4. Including other PHP files

PHP provides four commonly used constructs for including files.

### 4.1 include

`include` loads and evaluates another file.

```php
include "header.php";
```

If the file cannot be loaded, PHP issues a warning and normally continues execution.

Use it when the included component is useful but its absence should not necessarily stop the entire script.

### 4.2 include_once

`include_once` works like `include`, but PHP prevents the same file from being included more than once during a single script execution.

```php
include_once "functions.php";
```

This is useful when a file defines functions that should not be declared repeatedly.

### 4.3 require

`require` loads and evaluates another file.

```php
require "configuration.php";
```

If the required file cannot be loaded, PHP produces an error and stops normal script execution.

Use it when the application cannot work correctly without that file.

### 4.4 require_once

`require_once` combines the essential-file behavior of `require` with the once-only behavior of `include_once`.

```php
require_once "functions.php";
```

It is commonly used for essential files such as shared functions and configuration files.

### Comparison

| Statement | If file is missing | Prevents repeated inclusion |
|---|---|---|
| `include` | Warning; execution normally continues | No |
| `include_once` | Warning; execution normally continues | Yes |
| `require` | Error; execution stops | No |
| `require_once` | Error; execution stops | Yes |

**Practical rule:** Use `require_once` for essential shared code and `include` for components where continuing may be acceptable. Choose based on the role of the file, not simply habit.

## 5. Understanding `__DIR__`

`__DIR__` is a PHP magic constant. It returns the directory of the file in which it appears.

Example:

```php
require_once __DIR__ . "/includes/functions.php";
```

This builds a path to `functions.php` relative to the current PHP file's directory.

Why is this useful?

A relative path such as:

```php
require_once "includes/functions.php";
```

may be affected by the script's current working directory. Using `__DIR__` makes the path more predictable because it is anchored to the file containing the expression.

The dot (`.`) is PHP's string concatenation operator.

## 6. Creating reusable components

### 6.1 Shared header

A header component may contain:

- The HTML document declaration.
- The `head` section.
- The page title.
- Stylesheet references.
- The site's navigation.
- The opening body tag.

Instead of repeating this code in every page, create `includes/header.php` and include it.

The page can set variables before including the header:

```php
$pageTitle = "Student Portal";
$activePage = "home";

include __DIR__ . "/includes/header.php";
```

The included file can use variables that are available in the scope where it is included.

### 6.2 Shared footer

A footer component may contain:

- Copyright information.
- The application name.
- Common footer links.
- Closing layout elements.
- Closing body and HTML tags.

Create `includes/footer.php` and include it after the page's main content:

```php
include __DIR__ . "/includes/footer.php";
```

### 6.3 Shared helper functions

A helper file stores functions used by more than one page.

For example, create `includes/functions.php`:

```php
<?php

function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}
```

Load the file once:

```php
require_once __DIR__ . "/includes/functions.php";
```

Then use the helper:

```php
echo e($studentName);
```

The function `e()` is a short name for an HTML-escaping helper. It converts special characters to HTML entities so that untrusted text is displayed as text in an HTML context.

## 7. Secure output and the principle of context

Any data that comes from a user, a database, a file, or another external source should be treated as untrusted until handled appropriately.

For example:

```php
$studentName = '<script>alert("Hello");</script>';
```

Unsafe output:

```php
echo $studentName;
```

The browser may interpret the value as HTML and execute the script.

Safer output in an HTML text context:

```php
echo htmlspecialchars(
    $studentName,
    ENT_QUOTES | ENT_SUBSTITUTE,
    "UTF-8"
);
```

Or use the helper function:

```php
echo e($studentName);
```

### Important security distinctions

| Technique | What it protects or accomplishes |
|---|---|
| Validation | Checks whether input meets application rules. |
| Normalization | Converts input into a consistent form where appropriate. |
| HTML output encoding | Helps prevent HTML injection and XSS in HTML contexts. |
| Prepared SQL statements | Help prevent SQL injection by separating SQL code from data. |
| Password hashing | Stores password verifiers instead of plaintext passwords. |

`htmlspecialchars()` is not a universal security function. Use encoding appropriate to the output context. Do not use HTML escaping as a substitute for prepared SQL statements.

## 8. Practical implementation

Create the files described in Section 3.

### File A: `includes/functions.php`

```php
<?php

/*
|--------------------------------------------------------------------------
| REUSABLE FUNCTIONS
|--------------------------------------------------------------------------
| Functions in this file can be reused by any page that includes it.
*/

/**
 * Encode a value for safe display in an HTML text or quoted-attribute context.
 *
 * This is output encoding, not input validation or SQL sanitization.
 */
function e($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}
```

### File B: `includes/header.php`

```php
<?php

/*
|--------------------------------------------------------------------------
| SHARED PAGE HEADER
|--------------------------------------------------------------------------
| The page that includes this file may set $pageTitle and $activePage first.
*/

$pageTitle = $pageTitle ?? "SIWES Student Profile Management System";
$activePage = $activePage ?? "";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>

    <link rel="stylesheet" href="../../Week%202/Day%205/css/style.css">

    <style>
        .lesson-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 24px;
        }

        .lesson-nav a {
            margin-right: 14px;
        }

        .lesson-card {
            padding: 20px;
            margin: 18px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .lesson-note {
            padding: 12px;
            margin: 12px 0;
            background: #eef6ff;
            border-radius: 6px;
        }

        .lesson-footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
        }

        .active-link {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>

</head>

<body>

<header class="site-header">

    <div class="container header-content">

        <a class="brand" href="index.php">
            SIWES SPMS
        </a>

        <nav class="lesson-nav" aria-label="Main navigation">

            <a
                href="index.php"
                class="<?= $activePage === "home" ? "active-link" : "" ?>"
            >
                Home
            </a>

            <a href="#structure">Structure</a>

            <a href="#security">Security</a>

        </nav>

    </div>

</header>
```

### File C: `includes/footer.php`

```php
<footer class="site-footer lesson-footer">

    <div class="container">

        <p>SIWES Student Profile Management System</p>

        <p>Week 3 — Day 5: PHP Project Structure and Reusable Components</p>

    </div>

</footer>

</body>
</html>
```

### File D: `index.php`

```php
<?php

/*
|--------------------------------------------------------------------------
| WEEK 3 — DAY 5: PHP PROJECT STRUCTURE
|--------------------------------------------------------------------------
| This page demonstrates:
| - require_once for essential shared code
| - include for a reusable page component
| - reusable output-encoding function e()
| - separating page data from shared layout
*/

// __DIR__ is the absolute directory path of this file.
require_once __DIR__ . "/includes/functions.php";

// Page-specific information is prepared before the shared header.
$pageTitle = "PHP Structure | SIWES SPMS";
$activePage = "home";

// Example data for this demonstration.
$student = [
    "name" => "Ahmad Musa",
    "matric" => "UMYU/CSC/2024/001",
    "department" => "Computer Science",
    "level" => 400
];

$courses = [
    "Web Development",
    "Database Management",
    "Operating Systems",
    "Software Engineering"
];

// include inserts and executes the shared header at this location.
include __DIR__ . "/includes/header.php";

?>

<main class="lesson-container">

    <section class="hero">

        <h1>Organized PHP Application</h1>

        <p>
            This page uses shared PHP components instead of repeating
            the same document structure on every page.
        </p>

    </section>


    <section class="lesson-card" id="structure">

        <h2>Student Information</h2>

        <p>
            <strong>Name:</strong>
            <?= e($student["name"]) ?>
        </p>

        <p>
            <strong>Matric Number:</strong>
            <?= e($student["matric"]) ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?= e($student["department"]) ?>
        </p>

        <p>
            <strong>Level:</strong>
            <?= e($student["level"]) ?>
        </p>

    </section>


    <section class="lesson-card">

        <h2>Registered Courses</h2>

        <ul>

            <?php foreach ($courses as $course): ?>

                <li><?= e($course) ?></li>

            <?php endforeach; ?>

        </ul>

    </section>


    <section class="lesson-card" id="security">

        <h2>Safe Output Demonstration</h2>

        <?php

        // Treat this as untrusted text, even though it is hard-coded here.
        $exampleUntrustedText = '<script>alert("This should not execute");</script>';

        ?>

        <p>
            The following value is encoded before it is displayed:
        </p>

        <pre><?= e($exampleUntrustedText) ?></pre>

        <p>
            The browser displays the characters as text instead of
            interpreting them as an HTML script element.
        </p>

    </section>


    <section class="lesson-note">

        <strong>Remember:</strong>

        <code>require_once</code> loads the essential helper file once.

        <code>include</code> inserts the shared header component.

        The helper <code>e()</code> encodes values for HTML output.

    </section>

</main>

<?php

// Include the reusable footer after the page-specific content.
include __DIR__ . "/includes/footer.php";

?>
```

## 9. Understanding the execution order

When the browser requests `index.php`, PHP processes the file from top to bottom.

The important sequence is:

1. `require_once` loads `functions.php`.
2. The page defines its title and active navigation item.
3. The page creates its example student and course data.
4. `include` loads `header.php`.
5. PHP outputs the page-specific content.
6. `include` loads `footer.php`.
7. The completed HTML response is sent to the browser.

The shared files are not separate browser pages. PHP executes them as part of the requested page.

## 10. Run and test the application

1. Start Apache in the XAMPP Control Panel.
2. Confirm the files are in the correct directory.
3. Open this URL:

   `http://localhost/SIWES_SPMS/practice/Week%203/Day%205/index.php`

4. Confirm that the page title, navigation, student details and courses appear.
5. Confirm that the footer appears at the bottom.
6. Inspect the safe-output demonstration. The script-like text should appear as text and must not execute.
7. Temporarily change `$pageTitle` in `index.php` and observe the browser tab title.
8. Change the student information and confirm the page updates.

If PHP reports that `e()` is undefined, check that `functions.php` exists in the `includes` directory and that the `require_once` path is correct.

If the stylesheet does not load, inspect the browser's developer tools and verify the relative stylesheet path. The exercise reuses the stylesheet from Week 2, Day 5.

## 11. Practical assignments

Complete these exercises:

1. Add a reusable function named `formatStudentLevel()` in `functions.php`. It should accept a level number and return a readable label, such as `400 Level`.
2. Use the new function in `index.php`.
3. Add a reusable function named `getStudentStatus()` that returns `Active` or `Inactive` based on a Boolean argument.
4. Add a second page named `about.php`. It must reuse the same `functions.php`, `header.php`, and `footer.php`.
5. Set a different `$pageTitle` on `about.php`.
6. Set `$activePage` to `about` on that page and extend the navigation to demonstrate the active page.
7. Temporarily rename `functions.php` and observe what happens when `require_once` cannot find it. Restore the correct filename afterward.
8. Experiment with `include`, `include_once`, `require`, and `require_once` in a small temporary PHP test file. Observe the difference when a file exists, is missing, or is included more than once.

## 12. Security and maintainability rules

As the SPMS develops, follow these principles:

- Keep reusable code in shared files.
- Use `require_once` for essential files that should be loaded once.
- Use `__DIR__` to construct reliable paths relative to the current file.
- Keep page-specific data and content separate from shared layout.
- Encode untrusted values before displaying them in HTML.
- Validate submitted information on the server.
- Use prepared statements for database operations.
- Hash passwords with `password_hash()` before storing them.
- Do not display passwords, password hashes, or other secrets.
- Do not expose detailed error messages to ordinary users in a production application.

## 13. Git and GitHub

From the repository root, run:

```powershell
git status

git add "practice/Week 3/Day 5"

git diff --cached --stat

git commit -m "Add Week 3 Day 5 PHP structure and reusable components"

git push origin main

git status
```

## 14. Day 5 completion checklist

- [ ] Created the `practice/Week 3/Day 5/` directory.
- [ ] Created `php-project-structure.md`.
- [ ] Created `index.php`.
- [ ] Created the `includes/` directory.
- [ ] Created `functions.php`.
- [ ] Created `header.php`.
- [ ] Created `footer.php`.
- [ ] Tested the reusable components through localhost.
- [ ] Verified the safe-output demonstration.
- [ ] Completed the practical assignments.
- [ ] Committed and pushed the work to GitHub.

## 15. Week 3 review

Week 3 covered the foundations of JavaScript and PHP.

| Day | Topic | Main skills |
|---|---|---|
| Day 1 | JavaScript Fundamentals | Variables, data types, operators, conditions, loops and functions |
| Day 2 | DOM Manipulation and Events | DOM selection, event listeners, form interaction and browser-side validation |
| Day 3 | PHP Fundamentals | PHP syntax, variables, arrays, loops, conditions and functions |
| Day 4 | PHP Forms and HTTP Requests | GET, POST, superglobals, form processing and server-side validation |
| Day 5 | PHP Project Structure and Reusable Components | Includes, requires, reusable helpers, output encoding and code organization |

### What you should now understand

You should be able to explain:

1. The difference between JavaScript running in the browser and PHP running on the server.
2. How a browser submits an HTML form to a PHP script.
3. The difference between GET and POST.
4. How PHP retrieves submitted information through superglobals.
5. Why server-side validation is necessary.
6. Why untrusted output must be encoded.
7. How shared PHP files reduce code duplication.
8. Why a well-organized application is easier to maintain.

## 16. What comes next?

**Week 4 — MySQL Fundamentals and Database Design**

We will begin working with relational databases, tables, records, fields, primary keys, foreign keys, SQL statements and database relationships.

This is the next major step toward connecting our PHP application to MySQL and eventually implementing real student registration, login and profile management.
