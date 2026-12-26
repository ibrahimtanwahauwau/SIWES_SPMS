
# Week 3 – Day 1: JavaScript Fundamentals

## 1. Introduction

JavaScript is a high-level, dynamically typed,
general-purpose programming language.

In web development, JavaScript is commonly used
to introduce behaviour and interactivity into
web pages.

JavaScript can also execute outside web browsers
through environments such as Node.js.

## 2. Responsibilities of Frontend Technologies

- HTML: Structure and content.
- CSS: Presentation and layout.
- JavaScript: Behaviour and application logic.

## 3. Methods of Adding JavaScript

JavaScript can be added to an HTML document using:

### Inline JavaScript

JavaScript written inside an HTML event attribute.

Example:

    <button onclick="alert('Hello')">Click</button>

### Internal JavaScript

JavaScript written inside a script element.

Example:

    <script>
        console.log("Hello, JavaScript!");
    </script>

### External JavaScript

JavaScript written in a separate .js file.

Example:

    <script src="script.js" defer></script>

External JavaScript improves organization,
reusability and maintainability.

## 4. Variables and Constants

Variables are named bindings used to access values.

JavaScript provides three declaration keywords:

- var: Older variable declaration syntax.
- let: Block-scoped, reassignable binding.
- const: Block-scoped, non-reassignable binding.

Examples:

    let studentLevel = 300;
    studentLevel = 400;

    const institution = "UMYU";

A const binding cannot be reassigned, but the
contents of an object or array assigned to it
can still be modified.

## 5. Data Types

JavaScript has seven primitive data types:

| Type | Example |
|---|---|
| String | "Computer Science" |
| Number | 400 |
| Boolean | true |
| Undefined | undefined |
| Null | null |
| BigInt | 100n |
| Symbol | Symbol("id") |

Objects are non-primitive values.

Arrays and functions are special kinds of objects.

## 6. Operators

### Arithmetic Operators

- + Addition
- - Subtraction
- * Multiplication
- / Division
- % Remainder
- ** Exponentiation

### Assignment Operators

- = Assignment
- += Addition assignment
- -= Subtraction assignment

### Comparison Operators

- == Loose equality
- === Strict equality
- != Loose inequality
- !== Strict inequality
- > Greater than
- < Less than
- >= Greater than or equal to
- <= Less than or equal to

Strict equality is generally preferred because
it does not perform automatic type conversion.

### Logical Operators

- && Logical AND
- || Logical OR
- ! Logical NOT

## 7. Conditional Statements

Conditional statements allow a program to make
decisions based on specified conditions.

Common conditional structures include:

- if
- if...else
- if...else if...else
- switch

## 8. Loops

Loops repeatedly execute a block of instructions.

Common JavaScript loops include:

- for
- while
- do...while
- for...of
- for...in

## 9. Functions

A function is a reusable block of code designed
to perform a particular task.

A function may accept parameters and return
a result.

Example:

    function getFullName(firstName, lastName) {
        return firstName + " " + lastName;
    }

## 10. Arrays

An array is an ordered collection of values.

Example:

    const departments = [
        "Computer Science",
        "Mathematics",
        "Statistics"
    ];

Array indexing begins at zero.

## 11. Objects

An object represents a collection of properties.

Example:

    const student = {
        name: "Sample Student",
        level: 400,
        department: "Computer Science"
    };

Properties can be accessed using dot notation
or bracket notation.

## 12. Browser Developer Tools

Browser Developer Tools provide facilities
for inspecting and debugging web applications.

The Console allows developers to:

- Display program output.
- Inspect variables and objects.
- Execute JavaScript expressions.
- Identify runtime and syntax errors.

Common console methods include:

- console.log()
- console.info()
- console.warn()
- console.error()
- console.table()

## 13. Application to SPMS

JavaScript fundamentals will support:

- Registration form validation.
- Password confirmation.
- Student record representation.
- Interactive profile interfaces.
- Administrative search and filtering.
- Dynamic feedback messages.

Client-side JavaScript must not be relied upon
as the sole mechanism for authentication,
authorization or security validation.

## 14. Conclusion

JavaScript provides the programming foundation
required to introduce behaviour into the
Student Profile Management System.
