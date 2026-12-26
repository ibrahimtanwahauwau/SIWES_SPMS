
<?php
/*
|--------------------------------------------------------------------------
| WEEK 3 — DAY 3: PHP FUNDAMENTALS
|--------------------------------------------------------------------------
|
| This file demonstrates:
| 1. PHP variables and data types.
| 2. Output statements.
| 3. Arithmetic and comparison operators.
| 4. Conditional statements.
| 5. Indexed and associative arrays.
| 6. Loops.
| 7. Functions.
| 8. Combining PHP with HTML.
|
*/

// ----------------------------------------------------
// 1. VARIABLES AND DATA TYPES
// ----------------------------------------------------

// Student information.
$studentName = "Ahmad Musa";
$matricNumber = "UMYU/CSC/2024/001";
$age = 23;
$department = "Computer Science";
$level = 400;
$isRegistered = true;

// Displaying different data types for practice.
$studentStatus = $isRegistered ? "Registered" : "Not Registered";

// ----------------------------------------------------
// 2. OPERATORS AND CALCULATIONS
// ----------------------------------------------------

$scoreOne = 78;
$scoreTwo = 85;
$scoreThree = 69;

// Calculate the total score.
$totalScore = $scoreOne + $scoreTwo + $scoreThree;

// Calculate the average.
$averageScore = $totalScore / 3;

// ----------------------------------------------------
// 3. CONDITIONAL STATEMENTS
// ----------------------------------------------------

// Determine the student's grade.
if ($averageScore >= 70) {
    $grade = "A";
} elseif ($averageScore >= 60) {
    $grade = "B";
} elseif ($averageScore >= 50) {
    $grade = "C";
} elseif ($averageScore >= 45) {
    $grade = "D";
} else {
    $grade = "F";
}

// Determine the student's academic result.
if ($averageScore >= 50) {
    $academicResult = "Pass";
} else {
    $academicResult = "Fail";
}

// Determine whether the student is an adult.
if ($age >= 18) {
    $ageCategory = "Adult";
} else {
    $ageCategory = "Minor";
}

// ----------------------------------------------------
// 4. INDEXED ARRAY
// ----------------------------------------------------

// A list of courses registered by the student.
$courses = [
    "Computer Programming",
    "Database Management",
    "Operating Systems",
    "Software Engineering",
    "Web Development"
];

// ----------------------------------------------------
// 5. ASSOCIATIVE ARRAY
// ----------------------------------------------------

// An associative array stores information using keys.
$student = [
    "name" => $studentName,
    "matric" => $matricNumber,
    "age" => $age,
    "department" => $department,
    "level" => $level,
    "status" => $studentStatus
];

// ----------------------------------------------------
// 6. FUNCTION
// ----------------------------------------------------

// This function calculates the average of three scores.
function calculateAverage($first, $second, $third) {
    $total = $first + $second + $third;

    return $total / 3;
}

// Call the function.
$calculatedAverage = calculateAverage(
    $scoreOne,
    $scoreTwo,
    $scoreThree
);

// ----------------------------------------------------
// 7. CURRENT DATE
// ----------------------------------------------------

// PHP can retrieve the current server date.
$currentDate = date("l, d F Y");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Fundamentals - Student Information</title>

    <!-- Reuse the stylesheet created in Week 2, Day 5. -->
    <link rel="stylesheet" href="../../Week%202/Day%205/css/style.css">
</head>

<body>

    <header class="site-header">
        <div class="container header-content">

            <a href="#" class="brand">
                SIWES SPMS
            </a>

            <nav>
                <a href="#student">Student</a>
                <a href="#courses">Courses</a>
                <a href="#results">Results</a>
            </nav>

        </div>
    </header>

    <main class="container">

        <!-- INTRODUCTION -->
        <section class="hero">

            <h1>PHP Fundamentals</h1>

            <p>
                A practical demonstration of PHP variables,
                data types, operators, arrays, loops and functions.
            </p>

            <p>
                Today's Date:
                <strong><?= $currentDate ?></strong>
            </p>

        </section>


        <!-- STUDENT INFORMATION -->
        <section class="section" id="student">

            <h2>Student Information</h2>

            <div class="card">

                <p>
                    <strong>Full Name:</strong>
                    <?= $student["name"] ?>
                </p>

                <p>
                    <strong>Matric Number:</strong>
                    <?= $student["matric"] ?>
                </p>

                <p>
                    <strong>Age:</strong>
                    <?= $student["age"] ?>
                </p>

                <p>
                    <strong>Department:</strong>
                    <?= $student["department"] ?>
                </p>

                <p>
                    <strong>Level:</strong>
                    <?= $student["level"] ?> Level
                </p>

                <p>
                    <strong>Registration Status:</strong>
                    <?= $student["status"] ?>
                </p>

                <p>
                    <strong>Age Category:</strong>
                    <?= $ageCategory ?>
                </p>

            </div>

        </section>


        <!-- REGISTERED COURSES -->
        <section class="section" id="courses">

            <h2>Registered Courses</h2>

            <div class="card">

                <p>
                    The following courses are stored
                    in a PHP indexed array.
                </p>

                <ol>

                    <?php foreach ($courses as $course): ?>

                        <li><?= $course ?></li>

                    <?php endforeach; ?>

                </ol>

                <p>
                    <strong>Total Courses:</strong>
                    <?= count($courses) ?>
                </p>

            </div>

        </section>


        <!-- ACADEMIC RESULTS -->
        <section class="section" id="results">

            <h2>Academic Results</h2>

            <div class="card">

                <p>
                    <strong>Score One:</strong>
                    <?= $scoreOne ?>
                </p>

                <p>
                    <strong>Score Two:</strong>
                    <?= $scoreTwo ?>
                </p>

                <p>
                    <strong>Score Three:</strong>
                    <?= $scoreThree ?>
                </p>

                <hr>

                <p>
                    <strong>Total Score:</strong>
                    <?= $totalScore ?>
                </p>

                <p>
                    <strong>Average Score:</strong>
                    <?= number_format($averageScore, 2) ?>
                </p>

                <p>
                    <strong>Grade:</strong>
                    <?= $grade ?>
                </p>

                <p>
                    <strong>Academic Result:</strong>
                    <?= $academicResult ?>
                </p>

                <p>
                    <strong>Function Calculated Average:</strong>
                    <?= number_format($calculatedAverage, 2) ?>
                </p>

            </div>

        </section>


        <!-- PHP LOOP DEMONSTRATION -->
        <section class="section">

            <h2>Numbering Demonstration</h2>

            <div class="card">

                <p>
                    The following numbers are generated
                    using a PHP for loop:
                </p>

                <?php for ($number = 1; $number <= 5; $number++): ?>

                    <span>
                        <?= $number ?>
                    </span>

                <?php endfor; ?>

            </div>

        </section>

    </main>


    <footer class="site-footer">

        <div class="container">

            <p>
                SIWES Student Profile Management System
            </p>

            <p>
                Week 3 — Day 3: PHP Fundamentals
            </p>

        </div>

    </footer>

</body>

</html>
