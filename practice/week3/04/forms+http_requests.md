# WEEK 3 --- DAY 4: PHP FORMS AND HTTP REQUESTS

**Training:** SIWES Student Profile Management System (SPMS)\
**Week:** 3\
**Day:** 4 of 50\
**Topic:** PHP Forms and HTTP Requests

------------------------------------------------------------------------

## 1. Learning objectives

By the end of this practical session, you should be able to:

1.  Explain how HTML forms communicate with a PHP server.
2.  Describe the HTTP request-response cycle.
3.  Distinguish between GET and POST requests.
4.  Use PHP superglobals such as `$_GET`, `$_POST`, and `$_SERVER`.
5.  Retrieve and process submitted form data.
6.  Validate submitted information on the server.
7.  Safely display user-supplied information in HTML.
8.  Build a basic PHP form-processing workflow.

## 2. Understanding HTTP

HTTP stands for **Hypertext Transfer Protocol**. It is the
application-layer protocol used for communication between web clients
and web servers.

When a student submits a registration form, the following sequence takes
place:

1.  The browser displays the HTML form.
2.  The student enters information.
3.  The browser packages the form values into an HTTP request.
4.  The request is sent to the web server.
5.  Apache receives the request and invokes PHP to execute the requested
    PHP script.
6.  PHP retrieves and validates the submitted information.
7.  PHP generates a response.
8.  The web server sends the response to the browser.
9.  The browser displays the response.

The browser is the **client**. Apache and PHP operate on the **server**.

### Simplified request-response model

``` text
Student
   |
   v
Browser displays HTML form
   |
   v
Student submits the form
   |
   v
HTTP request (GET or POST)
   |
   v
Apache web server
   |
   v
PHP processes and validates data
   |
   v
HTTP response
   |
   v
Browser displays the result
```

A PHP file should be requested through a PHP-enabled web server. For
this project, use XAMPP and Apache. Do not open a PHP file directly
using a `file:///` address.

## 3. HTML forms

An HTML form collects information from a user and submits it to a
server.

Example:

``` html
<form action="process.php" method="POST">
    <label for="studentName">Full Name</label>

    <input
        type="text"
        id="studentName"
        name="studentName"
        required
    >

    <button type="submit">Register</button>
</form>
```

### Important form attributes

  -----------------------------------------------------------------------
  Attribute                           Purpose
  ----------------------------------- -----------------------------------
  `action`                            Specifies the URL or PHP script
                                      that receives the form submission.

  `method`                            Specifies the HTTP method, commonly
                                      GET or POST.

  `name`                              Identifies a form field in the
                                      submitted data.

  `id`                                Identifies an HTML element in the
                                      page; useful for labels, CSS, and
                                      JavaScript.

  `type`                              Specifies the kind of input, such
                                      as text, email, or password.

  `required`                          Requests browser-side validation
                                      that the field is not empty.
  -----------------------------------------------------------------------

**Important:** The `name` attribute is essential for normal form
submission. PHP uses the field's `name` to retrieve its submitted value.
The `id` attribute does not replace `name`.

For example:

``` html
<input type="text" name="studentName" id="studentName">
```

PHP retrieves this field using:

``` php
$studentName = $_POST["studentName"];
```

## 4. GET and POST request methods

GET and POST are HTTP methods. They describe the intended nature of a
request and are commonly used with HTML forms.

### 4.1 GET

GET is generally used to retrieve information. Form values are encoded
in the URL's query string.

Example:

``` html
<form action="search.php" method="GET">
    <input type="text" name="keyword">
    <button type="submit">Search</button>
</form>
```

If the user searches for `Computer Science`, the URL may look like:

``` text
search.php?keyword=Computer+Science
```

PHP retrieves the value through the `$_GET` superglobal:

``` php
$keyword = $_GET["keyword"] ?? "";
```

Common uses include:

-   Search forms.
-   Filtering records.
-   Pagination.
-   Retrieving information.
-   Shareable or bookmarkable search results.

Do not put passwords or confidential information in a GET query string.
URLs can be stored in browser history, server logs, bookmarks, and other
places.

### 4.2 POST

POST is commonly used to submit information for processing or to create
or modify server-side resources. Form values are sent in the request
body rather than being placed in the URL query string.

Example:

``` html
<form action="process.php" method="POST">
    <input type="text" name="studentName">
    <button type="submit">Submit</button>
</form>
```

PHP retrieves the submitted value through `$_POST`:

``` php
$studentName = $_POST["studentName"] ?? "";
```

Common uses include:

-   Student registration.
-   Login form submission.
-   Updating profile information.
-   Creating records.
-   Submitting information that changes server-side state.

### 4.3 GET versus POST

  -----------------------------------------------------------------------
  Feature                 GET                     POST
  ----------------------- ----------------------- -----------------------
  Typical purpose         Retrieve information    Submit information for
                                                  processing

  Form data location      URL query string        Request body

  Values visible in URL   Yes                     Not normally

  Suitable for bookmarks  Often, when the request Not in the same way
                          is safe                 

  Suitable for passwords  No                      Preferable to GET, but
                                                  requires HTTPS

  Data size               Subject to practical    Generally more flexible
                          URL limits              
  -----------------------------------------------------------------------

**Security clarification:** POST does not encrypt data. HTTPS protects
data in transit. Neither POST nor HTTPS replaces authentication,
authorization, validation, or secure password storage.

## 5. PHP superglobal variables

Superglobals are built-in PHP variables that are accessible throughout a
script without being declared as global.

Important superglobals for this lesson:

  -----------------------------------------------------------------------
  Superglobal                         Purpose
  ----------------------------------- -----------------------------------
  `$_GET`                             Contains values submitted through
                                      the URL query string.

  `$_POST`                            Contains values submitted in the
                                      body of a POST request, including
                                      ordinary form submissions.

  `$_SERVER`                          Contains server and request
                                      information.

  `$_REQUEST`                         May contain GET, POST, and COOKIE
                                      values depending on PHP
                                      configuration.
  -----------------------------------------------------------------------

Examples:

``` php
$studentName = $_POST["studentName"] ?? "";

$keyword = $_GET["keyword"] ?? "";

$requestMethod = $_SERVER["REQUEST_METHOD"];
```

### Checking the request method

A processing script can check whether the current request is POST:

``` php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    echo "A POST request was received.";
}
```

This is useful because a processing script should not assume that a form
has been submitted merely because someone opened its URL.

### Avoiding undefined array key warnings

This code can produce a warning if the field has not been submitted:

``` php
$name = $_POST["studentName"];
```

A safer approach is:

``` php
$name = $_POST["studentName"] ?? "";
```

The `??` operator is called the **null coalescing operator**. It
supplies the value on the right if the value on the left is absent or
`null`.

## 6. Retrieving and normalizing submitted data

Consider this form:

``` html
<form action="process.php" method="POST">
    <input type="text" name="studentName">
    <input type="email" name="email">
    <button type="submit">Submit</button>
</form>
```

A basic PHP processing script can retrieve the values:

``` php
<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $studentName = $_POST["studentName"] ?? "";
    $email = $_POST["email"] ?? "";

    echo "Student Name: " . $studentName;
    echo "Email: " . $email;
}
```

The field names in `$_POST` must match the HTML `name` attributes.

### Using trim()

`trim()` removes whitespace from the beginning and end of a string:

``` php
$studentName = trim($_POST["studentName"] ?? "");
```

For example, `"  Ahmad Musa  "` becomes `"Ahmad Musa"`.

Do not automatically trim passwords. Whitespace may legitimately be part
of a password, and changing it can alter the user's intended credential.

## 7. Server-side validation

Validation checks whether submitted information satisfies the
application's rules.

For a student registration form, possible rules include:

-   Full name must not be empty.
-   Matriculation number must not be empty.
-   Email address must have a valid format.
-   Department must be one of the permitted choices.
-   Password must meet the minimum length.
-   Password and confirmation must match.

HTML attributes such as `required`, `type="email"`, and `minlength`
provide useful browser-side checks. They are not sufficient on their own
because requests can be sent without using the form or browser
validation.

The server must independently validate all submitted data.

### 7.1 Check a required name

``` php
$studentName = trim($_POST["studentName"] ?? "");

if ($studentName === "") {
    echo "Student name is required.";
}
```

### 7.2 Validate an email address

``` php
$email = trim($_POST["email"] ?? "");

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email address.";
}
```

### 7.3 Check password length

``` php
$password = $_POST["password"] ?? "";

if (strlen($password) < 8) {
    echo "Password must contain at least 8 characters.";
}
```

### 7.4 Confirm passwords match

``` php
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";

if ($password !== $confirmPassword) {
    echo "Passwords do not match.";
}
```

### 7.5 Validate a value against an allowed list

A department should not be accepted merely because the browser displayed
a dropdown. A user can modify the submitted value.

``` php
$allowedDepartments = [
    "Computer Science",
    "Mathematics",
    "Physics",
    "Biology"
];

$department = trim($_POST["department"] ?? "");

if (!in_array($department, $allowedDepartments, true)) {
    echo "Please select a valid department.";
}
```

The third argument, `true`, requests strict comparison.

## 8. Safely displaying submitted information

Never insert untrusted user input directly into an HTML page.

For example, a user might submit:

``` html
<script>alert("Hello");</script>
```

If this value is inserted into an HTML document without appropriate
output encoding, the browser may interpret it as markup or executable
script. This can lead to cross-site scripting (XSS).

Use `htmlspecialchars()` when displaying untrusted text in an HTML
context:

``` php
$studentName = $_POST["studentName"] ?? "";

echo htmlspecialchars(
    $studentName,
    ENT_QUOTES,
    "UTF-8"
);
```

A reusable helper function can make this easier:

``` php
function escapeOutput($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

echo escapeOutput($studentName);
```

### Distinguish these operations

  -----------------------------------------------------------------------
  Operation                           Purpose
  ----------------------------------- -----------------------------------
  Validation                          Checks whether data meets
                                      application rules.

  `trim()`                            Removes surrounding whitespace from
                                      a string.

  Output encoding                     Makes untrusted data safe for a
                                      particular output context, such as
                                      HTML text.

  Prepared SQL statements             Separate SQL instructions from data
                                      to help prevent SQL injection.
  -----------------------------------------------------------------------

Output encoding is context-dependent. `htmlspecialchars()` is
appropriate for ordinary HTML text and quoted HTML attributes, but it is
not a universal encoder for JavaScript, CSS, URLs, or SQL.

## 9. The complete form-processing workflow

A typical PHP form-processing script follows this sequence:

1.  Check the request method.
2.  Retrieve submitted values.
3.  Normalize values where appropriate.
4.  Validate each field on the server.
5.  Collect validation errors.
6.  If errors exist, display them safely and allow correction.
7.  If the information is valid, perform the intended operation.
8.  Encode untrusted values before displaying them in HTML.

For this day's exercise, the intended operation is only to validate and
display the submitted information. We are not creating accounts or
inserting records into MySQL yet.

## 10. Practical project structure

Create the following directory and files inside the repository:

``` text
SIWES_SPMS/
└── practice/
    └── Week 3/
        └── Day 4/
            ├── php-forms-and-http-requests.md
            ├── index.php
            └── process.php
```

  -----------------------------------------------------------------------
  File                                Responsibility
  ----------------------------------- -----------------------------------
  `php-forms-and-http-requests.md`    Study notes and practical
                                      reference.

  `index.php`                         Displays a GET search form and a
                                      POST registration form.

  `process.php`                       Receives the POST request,
                                      validates submitted fields, and
                                      displays the result.
  -----------------------------------------------------------------------

Reuse the stylesheet created in Week 2, Day 5:

``` text
../../Week%202/Day%205/css/style.css
```

## 11. Practical application: GET search form

In `index.php`, create a GET form:

``` html
<form action="index.php" method="GET">
    <label for="keyword">Search Keyword</label>

    <input
        type="text"
        id="keyword"
        name="keyword"
        placeholder="Enter a name or matric number"
    >

    <button type="submit">Search</button>
</form>
```

Retrieve and display the search term safely:

``` php
<?php

$searchKeyword = trim($_GET["keyword"] ?? "");
$searchSubmitted = isset($_GET["keyword"]);

?>

<?php if ($searchSubmitted): ?>

    <?php if ($searchKeyword !== ""): ?>

        <p>
            You searched for:
            <?= htmlspecialchars($searchKeyword, ENT_QUOTES, "UTF-8") ?>
        </p>

    <?php else: ?>

        <p>Please enter a search keyword.</p>

    <?php endif; ?>

<?php endif; ?>
```

This is a demonstration only. It does not search a database.

## 12. Practical application: POST registration form

In `index.php`, create a POST form that submits to `process.php`:

``` html
<form action="process.php" method="POST">

    <label for="studentName">Full Name</label>
    <input
        type="text"
        id="studentName"
        name="studentName"
        required
    >

    <label for="matricNumber">Matric Number</label>
    <input
        type="text"
        id="matricNumber"
        name="matricNumber"
        required
    >

    <label for="email">Email Address</label>
    <input
        type="email"
        id="email"
        name="email"
        required
    >

    <label for="department">Department</label>
    <select id="department" name="department" required>
        <option value="">Select Department</option>
        <option value="Computer Science">Computer Science</option>
        <option value="Mathematics">Mathematics</option>
        <option value="Physics">Physics</option>
        <option value="Biology">Biology</option>
    </select>

    <label for="password">Password</label>
    <input
        type="password"
        id="password"
        name="password"
        minlength="8"
        required
    >

    <label for="confirmPassword">Confirm Password</label>
    <input
        type="password"
        id="confirmPassword"
        name="confirmPassword"
        required
    >

    <button type="submit">Submit Registration</button>

</form>
```

Notice that every field has a `name` attribute. These names are used by
PHP when retrieving the submitted values.

## 13. Practical application: processing the POST request

In `process.php`, implement the following processing logic:

``` php
<?php

// 1. Accept only POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// 2. Retrieve and normalize submitted text.
$studentName = trim($_POST["studentName"] ?? "");
$matricNumber = trim($_POST["matricNumber"] ?? "");
$email = trim($_POST["email"] ?? "");
$department = trim($_POST["department"] ?? "");

// Do not trim passwords automatically.
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirmPassword"] ?? "";

// 3. Prepare an array for validation errors.
$errors = [];

// 4. Validate the student name.
if ($studentName === "") {
    $errors[] = "Student name is required.";
}

// 5. Validate the matric number.
if ($matricNumber === "") {
    $errors[] = "Matric number is required.";
}

// 6. Validate the email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please provide a valid email address.";
}

// 7. Validate the department.
$allowedDepartments = [
    "Computer Science",
    "Mathematics",
    "Physics",
    "Biology"
];

if (!in_array($department, $allowedDepartments, true)) {
    $errors[] = "Please select a valid department.";
}

// 8. Validate password length.
if (strlen($password) < 8) {
    $errors[] = "Password must contain at least 8 characters.";
}

// 9. Confirm that both passwords match.
if ($password !== $confirmPassword) {
    $errors[] = "The passwords do not match.";
}

// 10. Define a helper function for HTML output.
function escapeOutput($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>
```

Use the `$errors` array to decide what to display:

``` php
<?php if (!empty($errors)): ?>

    <h2>Registration Unsuccessful</h2>

    <?php foreach ($errors as $error): ?>
        <p><?= escapeOutput($error) ?></p>
    <?php endforeach; ?>

<?php else: ?>

    <h2>Registration Information Validated!</h2>

    <p>
        Full Name:
        <?= escapeOutput($studentName) ?>
    </p>

    <p>
        Matric Number:
        <?= escapeOutput($matricNumber) ?>
    </p>

    <p>
        Email:
        <?= escapeOutput($email) ?>
    </p>

    <p>
        Department:
        <?= escapeOutput($department) ?>
    </p>

    <p>Password: Not displayed.</p>

<?php endif; ?>
```

The complete practical files should include appropriate HTML document
structure, page headings, navigation, styling, and a link back to the
registration page. The snippets above explain the core processing logic;
use the complete `index.php` and `process.php` implementations supplied
in the Day 4 lesson.

**Important:** Successful validation does not mean that a student
account has been created. This exercise does not save anything to MySQL.

## 14. Running the practical application

1.  Open the XAMPP Control Panel.

2.  Start Apache.

3.  Ensure the repository is located at `C:\xampp\htdocs\SIWES_SPMS`.

4.  Open the following URL in your browser:

    `http://localhost/SIWES_SPMS/practice/Week%203/Day%204/index.php`

5.  Test the GET search form.

6.  Test the POST registration form.

7.  Inspect the resulting page and URL.

### Test A: GET request

1.  Enter `Ahmad Musa` in the search field.
2.  Click Search.
3.  Observe the URL.
4.  Notice that the keyword appears in the query string.
5.  Search for another name.

An example URL:

``` text
http://localhost/SIWES_SPMS/practice/Week%203/Day%204/index.php?keyword=Ahmad+Musa
```

### Test B: POST request

Use these sample values:

  Field              Test value
  ------------------ -------------------
  Full Name          Ahmad Musa
  Matric Number      UMYU/CSC/2024/001
  Email              ahmad@example.com
  Department         Computer Science
  Password           `student123`
  Confirm Password   `student123`

Submit the form. You should receive a successful validation message.

Notice that the submitted form fields are not placed in the URL query
string.

### Test C: Server-side validation

Try these experiments:

1.  Enter an invalid email address.

2.  Enter a password shorter than eight characters.

3.  Enter two different passwords.

4.  Temporarily remove `required` from the HTML inputs and submit empty
    fields.

5.  Change the department value in the HTML to a value outside the
    allowed list.

6.  Enter the following text as the student's name:

    ``` html
    <script>alert("Testing");</script>
    ```

7.  Confirm that the submitted text is displayed as text and does not
    execute as JavaScript.

Removing browser-side validation temporarily helps demonstrate that PHP
validation works independently.

## 15. Additional practical assignments

Complete these exercises after testing the supplied application:

1.  Add a phone number field to the registration form and retrieve it in
    `process.php`.
2.  Add a date-of-birth field and validate that a date was provided.
3.  Add a new department to the allowed-departments array.
4.  Modify the search form to include a second field named `department`.
5.  Display both search values after submission.
6.  Add a validation rule requiring the matric number to contain at
    least five characters.
7.  Create a separate PHP page named `request-info.php` that displays
    the current request method using `$_SERVER["REQUEST_METHOD"]`.
8.  Experiment with `$_GET`, `$_POST`, and `$_SERVER` using `var_dump()`
    to understand the information they contain. Do not dump passwords or
    other sensitive information.

## 16. Security lessons

Keep these principles in mind:

-   Never trust submitted data. Users can manipulate requests before
    they reach your PHP script.
-   Never rely exclusively on JavaScript or HTML validation. Validate on
    the server.
-   Never display untrusted input directly. Use appropriate output
    encoding.
-   Never store passwords as plain text. For actual account
    registration, use PHP's `password_hash()` and verify passwords with
    `password_verify()`.
-   Use HTTPS to protect information in transit.
-   When database integration begins, use prepared statements rather
    than inserting submitted values directly into SQL queries.

## 17. Git and GitHub

After completing and testing the day's work, open the VS Code terminal
at the repository root:

``` powershell
git status

git add "practice/Week 3/Day 4"

git diff --cached --stat

git commit -m "Add Week 3 Day 4 PHP forms and HTTP requests"

git push origin main

git status
```

## 18. Day 4 completion checklist

-   [ ] Created the `practice/Week 3/Day 4/` directory.
-   [ ] Created `php-forms-and-http-requests.md`.
-   [ ] Created `index.php`.
-   [ ] Created `process.php`.
-   [ ] Tested the GET search form.
-   [ ] Tested the POST registration form.
-   [ ] Tested server-side validation.
-   [ ] Tested safe output encoding.
-   [ ] Completed the additional practical assignments.
-   [ ] Committed and pushed the work to GitHub.

## 19. Day 4 summary

Today, we studied:

-   HTML forms and their attributes.
-   HTTP requests and responses.
-   GET and POST methods.
-   PHP superglobals.
-   Retrieving and processing form data.
-   Checking request methods.
-   Server-side validation.
-   Safe HTML output using `htmlspecialchars()`.

These concepts prepare us to implement the registration and login
workflows in the Student Profile Management System.

## 20. What comes next?

**Week 3 --- Day 5: PHP Project Structure, Reusable Components and
Secure Output**

The next session will cover:

-   Organizing PHP application files.
-   `include`, `include_once`, `require`, and `require_once`.
-   Reusable page components.
-   Separating application logic from presentation.
-   Consistent output encoding.
-   Preparing a maintainable foundation for database integration.
