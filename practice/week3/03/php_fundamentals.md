
# WEEK 3 — DAY 3: PHP FUNDAMENTALS

## 1. Introduction to PHP

PHP stands for PHP: Hypertext Preprocessor.

It is a server-side scripting language primarily used for web development.

PHP can:
- Process information submitted through HTML forms.
- Communicate with databases such as MySQL.
- Manage user registration and login.
- Create dynamic webpages.
- Process files and user requests.
- Generate HTML content dynamically.

### Client-side vs Server-side

JavaScript commonly runs in the user's browser.

PHP runs on the web server.

When a browser requests a PHP page:

1. The browser sends a request to the server.
2. The web server passes the PHP file to the PHP interpreter.
3. PHP executes the instructions.
4. The server sends the generated response to the browser.
5. The browser displays the resulting HTML.

The browser normally receives the generated output, not the PHP source code.

## 2. Running PHP with XAMPP

PHP files must be processed by a PHP-enabled server.

For our practical work:

1. Start Apache from the XAMPP Control Panel.
2. Ensure your project is inside `C:\xampp\htdocs\`.
3. Open your browser.
4. Visit:

   http://localhost/SIWES_SPMS/practice/Week%203/Day%203/index.php

Do not open a PHP file by double-clicking it or using a `file:///` address.

## 3. PHP Syntax

PHP code is written inside PHP opening and closing tags.

```php
<?php
    echo "Hello, World!";
?>
```

The `<?php` tag begins PHP code.

The `?>` tag ends a PHP code block.

The `echo` statement outputs information.

Most PHP statements end with a semicolon (`;`).

PHP variable names are case-sensitive.

## 4. Comments

Comments explain code and are ignored during execution.

Single-line comments:

```php
// This is a single-line comment.

# This is also a single-line comment.
```

Multi-line comments:

```php
/*
This is a multi-line comment.
It can cover several lines.
*/
```

## 5. Variables

A variable stores information that can be used later.

PHP variables begin with the dollar sign (`$`).

```php
<?php
    $studentName = "Ahmad Musa";
    $matricNumber = "UMYU/CSC/2024/001";
    $age = 23;
    $isRegistered = true;
?>
```

Rules and conventions:

- A variable begins with `$`.
- A variable name must begin with a letter or underscore after `$`.
- A variable name cannot begin with a number.
- Variable names are case-sensitive.
- Use meaningful variable names.

Examples:

```php
$studentName = "Ahmad";
$studentAge = 23;

$StudentAge = 25; // Different variable.
```

## 6. PHP Data Types

Common PHP data types include:

### String

Stores text.

```php
$name = "Ahmad Musa";
```

### Integer

Stores whole numbers.

```php
$age = 23;
```

### Float

Stores decimal numbers.

```php
$average = 78.5;
```

### Boolean

Stores either `true` or `false`.

```php
$isActive = true;
```

### Array

Stores multiple values in one variable.

```php
$departments = ["Computer Science", "Mathematics", "Physics"];
```

### NULL

Represents a variable with no value.

```php
$middleName = null;
```

Use `var_dump()` to inspect a value and its data type.

```php
var_dump($age);
```

## 7. Output Statements

PHP provides several ways to display information.

### echo

```php
echo "Welcome to PHP";
```

### print

```php
print "Welcome to PHP";
```

### var_dump

```php
var_dump($studentName);
```

`echo` and `print` display output. `var_dump()` is particularly useful for debugging.

## 8. Operators

Operators perform operations on values and variables.

### Arithmetic operators

| Operator | Meaning |
|---|---|
| + | Addition |
| - | Subtraction |
| * | Multiplication |
| / | Division |
| % | Modulus (remainder) |
| ** | Exponentiation |

Example:

```php
$firstNumber = 20;
$secondNumber = 5;

$sum = $firstNumber + $secondNumber;
$difference = $firstNumber - $secondNumber;
$product = $firstNumber * $secondNumber;
$quotient = $firstNumber / $secondNumber;
$remainder = $firstNumber % $secondNumber;
```

### Assignment operators

| Operator | Meaning |
|---|---|
| = | Assign |
| += | Add and assign |
| -= | Subtract and assign |
| *= | Multiply and assign |
| /= | Divide and assign |

Example:

```php
$total = 10;
$total += 5; // $total is now 15.
```

### Comparison operators

| Operator | Meaning |
|---|---|
| == | Equal in value |
| === | Identical in value and type |
| != | Not equal |
| !== | Not identical |
| > | Greater than |
| < | Less than |
| >= | Greater than or equal |
| <= | Less than or equal |

Example:

```php
$age = 20;

var_dump($age == "20");  // true
var_dump($age === "20"); // false
```

Prefer strict comparisons (`===` and `!==`) when appropriate.

### Logical operators

| Operator | Meaning |
|---|---|
| && | AND |
| \|\| | OR |
| ! | NOT |

Example:

```php
$hasMatricNumber = true;
$hasPassword = true;

if ($hasMatricNumber && $hasPassword) {
    echo "Information is available.";
}
```

## 9. Conditional Statements

Conditional statements allow a program to make decisions.

### if

```php
$score = 75;

if ($score >= 50) {
    echo "Pass";
}
```

### if...else

```php
$score = 45;

if ($score >= 50) {
    echo "Pass";
} else {
    echo "Fail";
}
```

### if...elseif...else

```php
$score = 75;

if ($score >= 70) {
    echo "Grade A";
} elseif ($score >= 60) {
    echo "Grade B";
} elseif ($score >= 50) {
    echo "Grade C";
} else {
    echo "Fail";
}
```

### switch

```php
$department = "Computer Science";

switch ($department) {
    case "Computer Science":
        echo "Department of Computer Science";
        break;

    case "Mathematics":
        echo "Department of Mathematics";
        break;

    default:
        echo "Department not found";
}
```

## 10. Loops

Loops repeat instructions.

### for loop

Used when the number of repetitions is known or controlled by a counter.

```php
for ($i = 1; $i <= 5; $i++) {
    echo $i . "<br>";
}
```

### while loop

Repeats while a condition remains true.

```php
$count = 1;

while ($count <= 5) {
    echo $count . "<br>";
    $count++;
}
```

### foreach loop

Commonly used to process array elements.

```php
$departments = [
    "Computer Science",
    "Mathematics",
    "Physics"
];

foreach ($departments as $department) {
    echo $department . "<br>";
}
```

## 11. Arrays

An array stores multiple values in a single variable.

### Indexed arrays

Values are accessed using numerical indexes.

```php
$subjects = [
    "Programming",
    "Database Systems",
    "Operating Systems"
];

echo $subjects[0];
```

Array indexes normally begin at zero.

### Associative arrays

Values are accessed using named keys.

```php
$student = [
    "name" => "Ahmad Musa",
    "matric" => "UMYU/CSC/2024/001",
    "department" => "Computer Science"
];

echo $student["name"];
```

### Multidimensional arrays

An array can contain other arrays.

```php
$students = [
    [
        "name" => "Ahmad Musa",
        "matric" => "UMYU/CSC/2024/001"
    ],
    [
        "name" => "Fatima Aliyu",
        "matric" => "UMYU/CSC/2024/002"
    ]
];

echo $students[0]["name"];
```

## 12. Functions

A function is a reusable block of code that performs a particular task.

### Declaring and calling a function

```php
function greetStudent() {
    echo "Welcome, student!";
}

greetStudent();
```

### Functions with parameters

```php
function greetByName($name) {
    echo "Welcome, " . $name;
}

greetByName("Ahmad");
```

### Functions with return values

```php
function calculateTotal($first, $second) {
    return $first + $second;
}

$total = calculateTotal(20, 30);

echo $total;
```

The `return` statement sends a value back to the point where the function was called.

## 13. PHP and HTML

PHP can be embedded inside HTML.

```php
<?php
    $studentName = "Ahmad Musa";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Profile</title>
</head>
<body>
    <h1>Student Profile</h1>

    <p>
        Student Name:
        <?php echo $studentName; ?>
    </p>
</body>
</html>
```

The short echo syntax is also available:

```php
<?= $studentName ?>
```

It is equivalent to:

```php
<?php echo $studentName; ?>
```

## 14. Important Distinction: PHP and JavaScript

| Feature | PHP | JavaScript |
|---|---|---|
| Common execution location | Server | Browser |
| Main role in our project | Backend logic | Frontend interaction |
| Database communication | Commonly through backend libraries | Usually through a backend API |
| File extension | .php | .js |
| Variable declaration | `$name` | `let name` or `const name` |

Both languages can be used together in one web application.

## 15. Practical Exercise

Create a PHP page that:

1. Stores a student's name, matric number, age and department.
2. Displays those details.
3. Uses a conditional statement to determine whether the student is an adult.
4. Uses an array to store at least five courses.
5. Uses a loop to display all five courses.
6. Creates a function that calculates the average of three scores.
7. Displays the average and assigns a grade using conditional statements.

## 16. Day 3 Summary

Today, we studied:

- PHP syntax and execution.
- Variables and data types.
- Output statements and comments.
- Operators.
- Conditional statements.
- Loops.
- Indexed, associative and multidimensional arrays.
- Functions.
- Embedding PHP inside HTML.

These fundamentals prepare us to process user input and build dynamic backend functionality in the coming days.
