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

        <p><strong>Name:</strong> <?= e($student["name"]) ?></p>
        <p><strong>Matric Number:</strong> <?= e($student["matric"]) ?></p>
        <p><strong>Department:</strong> <?= e($student["department"]) ?></p>
        <p><strong>Level:</strong> <?= e($student["level"]) ?></p>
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
// include the reusable footer after the page-specific content.
include __DIR__ . "/includes/footer.php";
?>
