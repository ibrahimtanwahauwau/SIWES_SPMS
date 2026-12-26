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
        .lesson-container { max-width: 1000px; margin: 0 auto; padding: 24px; }
        .lesson-nav a { margin-right: 14px; }
        .lesson-card { padding: 20px; margin: 18px 0; border: 1px solid #ddd; border-radius: 8px; }
        .lesson-note { padding: 12px; margin: 12px 0; background: #eef6ff; border-radius: 6px; }
        .lesson-footer { margin-top: 40px; padding: 20px; text-align: center; }
        .active-link { font-weight: bold; text-decoration: underline; }
    </style>
</head>
<body>
<header class="site-header">
    <div class="container header-content">
        <a class="brand" href="index.php">SIWES SPMS</a>
        <nav class="lesson-nav" aria-label="Main navigation">
            <a href="index.php" class="<?= $activePage === "home" ? "active-link" : "" ?>">Home</a>
            <a href="#structure">Structure</a>
            <a href="#security">Security</a>
        </nav>
    </div>
</header>
