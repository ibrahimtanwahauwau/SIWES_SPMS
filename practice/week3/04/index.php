
<?php
/*
|--------------------------------------------------------------------------
| WEEK 3 — DAY 4: PHP FORMS AND HTTP REQUESTS
|--------------------------------------------------------------------------
|
| This file demonstrates:
| 1. HTML forms.
| 2. GET requests.
| 3. POST requests.
| 4. PHP superglobals.
| 5. Reading submitted information.
|
*/

// ----------------------------------------------------
// 1. PROCESS THE GET SEARCH REQUEST
// ----------------------------------------------------

// Retrieve the keyword if it exists.
// trim() removes unnecessary surrounding whitespace.
$searchKeyword = trim($_GET["keyword"] ?? "");

// Determine whether a search was submitted.
$searchSubmitted = isset($_GET["keyword"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Forms and HTTP Requests</title>

    <!-- Reuse the stylesheet from Week 2, Day 5. -->
    <link rel="stylesheet" href="../../Week%202/Day%205/css/style.css">

    <style>
        /* Small styles specifically for today's exercises. */

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font: inherit;
        }

        .demo-form {
            max-width: 650px;
        }

        .demo-form button {
            padding: 11px 20px;
            cursor: pointer;
        }

        .notice {
            padding: 12px;
            margin: 15px 0;
            border-radius: 5px;
            background: #e8f3ff;
        }
    </style>

</head>

<body>

    <header class="site-header">

        <div class="container header-content">

            <a href="#" class="brand">
                SIWES SPMS
            </a>

            <nav>
                <a href="#get-example">GET</a>
                <a href="#post-example">POST</a>
            </nav>

        </div>

    </header>


    <main class="container">

        <!-- PAGE INTRODUCTION -->
        <section class="hero">

            <h1>PHP Forms and HTTP Requests</h1>

            <p>
                Learn how HTML forms submit information
                to PHP using GET and POST requests.
            </p>

        </section>


        <!-- GET REQUEST EXAMPLE -->
        <section class="section" id="get-example">

            <h2>1. GET Request — Student Search</h2>

            <div class="card">

                <p>
                    This form uses GET to submit a search keyword.
                    The submitted value appears in the URL.
                </p>

                <form
                    action="index.php"
                    method="GET"
                    class="demo-form"
                >

                    <div class="form-group">

                        <label for="keyword">
                            Search Keyword
                        </label>

                        <input
                            type="text"
                            id="keyword"
                            name="keyword"
                            placeholder="Enter a student name or matric number"
                            value="<?= htmlspecialchars($searchKeyword, ENT_QUOTES, "UTF-8") ?>"
                        >

                    </div>

                    <button type="submit">
                        Search
                    </button>

                </form>


                <?php if ($searchSubmitted): ?>

                    <div class="notice">

                        <?php if ($searchKeyword !== ""): ?>

                            <p>
                                You searched for:
                                <strong>
                                    <?= htmlspecialchars($searchKeyword, ENT_QUOTES, "UTF-8") ?>
                                </strong>
                            </p>

                            <p>
                                This is only a demonstration.
                                We have not connected a database yet.
                            </p>

                        <?php else: ?>

                            <p>
                                Please enter a search keyword.
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- POST REQUEST EXAMPLE -->
        <section class="section" id="post-example">

            <h2>2. POST Request — Student Registration</h2>

            <div class="card">

                <p>
                    This form uses POST to submit student information
                    to a separate PHP processing file.
                </p>

                <form
                    action="process.php"
                    method="POST"
                    class="demo-form"
                >

                    <!-- STUDENT NAME -->
                    <div class="form-group">

                        <label for="studentName">
                            Full Name
                        </label>

                        <input
                            type="text"
                            id="studentName"
                            name="studentName"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>


                    <!-- MATRIC NUMBER -->
                    <div class="form-group">

                        <label for="matricNumber">
                            Matric Number
                        </label>

                        <input
                            type="text"
                            id="matricNumber"
                            name="matricNumber"
                            placeholder="e.g. UMYU/CSC/2024/001"
                            required
                        >

                    </div>


                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="student@example.com"
                            required
                        >

                    </div>


                    <!-- DEPARTMENT -->
                    <div class="form-group">

                        <label for="department">
                            Department
                        </label>

                        <select
                            id="department"
                            name="department"
                            required
                        >

                            <option value="">
                                Select Department
                            </option>

                            <option value="Computer Science">
                                Computer Science
                            </option>

                            <option value="Mathematics">
                                Mathematics
                            </option>

                            <option value="Physics">
                                Physics
                            </option>

                            <option value="Biology">
                                Biology
                            </option>

                        </select>

                    </div>


                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label for="password">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="At least 8 characters"
                            minlength="8"
                            required
                        >

                    </div>


                    <!-- CONFIRM PASSWORD -->
                    <div class="form-group">

                        <label for="confirmPassword">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            id="confirmPassword"
                            name="confirmPassword"
                            placeholder="Enter your password again"
                            required
                        >

                    </div>


                    <button type="submit">
                        Submit Registration
                    </button>

                </form>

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
