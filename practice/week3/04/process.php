
<?php
/*
|--------------------------------------------------------------------------
| WEEK 3 — DAY 4: FORM PROCESSING
|--------------------------------------------------------------------------
|
| This file demonstrates:
| 1. Checking the HTTP request method.
| 2. Retrieving POST data.
| 3. Normalizing submitted values.
| 4. Server-side validation.
| 5. Password confirmation.
| 6. Safely displaying submitted information.
|
*/

// ----------------------------------------------------
// 1. ACCEPT ONLY POST REQUESTS
// ----------------------------------------------------

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    // Redirect visitors who did not submit the form.
    header("Location: index.php#post-example");

    exit;
}


// ----------------------------------------------------
// 2. RETRIEVE FORM DATA
// ----------------------------------------------------

// trim() removes unnecessary spaces around text values.

$studentName = trim($_POST["studentName"] ?? "");

$matricNumber = trim($_POST["matricNumber"] ?? "");

$email = trim($_POST["email"] ?? "");

$department = trim($_POST["department"] ?? "");

// Passwords are not trimmed because whitespace can
// legitimately be part of a password.

$password = $_POST["password"] ?? "";

$confirmPassword = $_POST["confirmPassword"] ?? "";


// ----------------------------------------------------
// 3. CREATE AN EMPTY VALIDATION ERROR ARRAY
// ----------------------------------------------------

$errors = [];


// ----------------------------------------------------
// 4. VALIDATE STUDENT NAME
// ----------------------------------------------------

if ($studentName === "") {

    $errors[] = "Student name is required.";

}


// ----------------------------------------------------
// 5. VALIDATE MATRIC NUMBER
// ----------------------------------------------------

if ($matricNumber === "") {

    $errors[] = "Matric number is required.";

}


// ----------------------------------------------------
// 6. VALIDATE EMAIL ADDRESS
// ----------------------------------------------------

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors[] = "Please provide a valid email address.";

}


// ----------------------------------------------------
// 7. VALIDATE DEPARTMENT
// ----------------------------------------------------

// Only accept departments included in our allowed list.

$allowedDepartments = [
    "Computer Science",
    "Mathematics",
    "Physics",
    "Biology"
];

if (!in_array($department, $allowedDepartments, true)) {

    $errors[] = "Please select a valid department.";

}


// ----------------------------------------------------
// 8. VALIDATE PASSWORD
// ----------------------------------------------------

if (strlen($password) < 8) {

    $errors[] = "Password must contain at least 8 characters.";

}


// ----------------------------------------------------
// 9. CONFIRM PASSWORD
// ----------------------------------------------------

if ($password !== $confirmPassword) {

    $errors[] = "The passwords do not match.";

}


// ----------------------------------------------------
// 10. HELPER FUNCTION FOR SAFE HTML OUTPUT
// ----------------------------------------------------

function escapeOutput($value) {

    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Processing</title>

    <link rel="stylesheet" href="../../Week%202/Day%205/css/style.css">

    <style>
        .result-card {
            max-width: 700px;
            margin: 30px auto;
        }

        .error-message {
            padding: 12px;
            margin-bottom: 12px;
            border-left: 4px solid #dc2626;
            background: #fee2e2;
        }

        .success-message {
            padding: 12px;
            margin-bottom: 15px;
            border-left: 4px solid #16a34a;
            background: #dcfce7;
        }

        .result-card p {
            margin-bottom: 12px;
        }
    </style>

</head>

<body>

    <header class="site-header">

        <div class="container header-content">

            <a href="index.php" class="brand">
                SIWES SPMS
            </a>

        </div>

    </header>


    <main class="container">

        <section class="hero">

            <h1>Form Processing Result</h1>

            <p>
                The PHP server has received your registration request.
            </p>

        </section>


        <section class="section">

            <div class="card result-card">

                <?php if (!empty($errors)): ?>

                    <!-- DISPLAY VALIDATION ERRORS -->

                    <h2>Registration Unsuccessful</h2>

                    <p>
                        Please correct the following problems:
                    </p>

                    <?php foreach ($errors as $error): ?>

                        <div class="error-message">

                            <?= escapeOutput($error) ?>

                        </div>

                    <?php endforeach; ?>


                <?php else: ?>

                    <!-- DISPLAY SUCCESSFUL VALIDATION -->

                    <div class="success-message">

                        <h2>Registration Information Validated!</h2>

                        <p>
                            All submitted information passed
                            our basic server-side validation.
                        </p>

                    </div>


                    <h3>Submitted Student Information</h3>

                    <p>
                        <strong>Full Name:</strong>
                        <?= escapeOutput($studentName) ?>
                    </p>

                    <p>
                        <strong>Matric Number:</strong>
                        <?= escapeOutput($matricNumber) ?>
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <?= escapeOutput($email) ?>
                    </p>

                    <p>
                        <strong>Department:</strong>
                        <?= escapeOutput($department) ?>
                    </p>

                    <p>
                        <strong>Password:</strong>
                        Not displayed for security reasons.
                    </p>

                    <p>
                        <strong>Password Confirmation:</strong>
                        Matched successfully.
                    </p>

                    <hr>

                    <p>
                        <strong>Important:</strong>
                        This exercise only validates and displays
                        submitted information. It does not create
                        a student account or save records in MySQL.
                    </p>

                <?php endif; ?>


                <p>
                    <a href="index.php">
                        Return to the registration page
                    </a>
                </p>

            </div>

        </section>

    </main>


    <footer class="site-footer">

        <div class="container">

            <p>
                SIWES Student Profile Management System
            </p>

            <p>
                Week 3 — Day 4: PHP Forms and HTTP Requests
            </p>

        </div>

    </footer>

</body>

</html>
