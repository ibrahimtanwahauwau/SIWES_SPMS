
// =====================================================
// STUDENT PROFILE MANAGEMENT SYSTEM
// Week 3 - Day 1: JavaScript Fundamentals
// =====================================================


// Strict mode helps identify certain programming mistakes.
"use strict";


// =====================================================
// EXERCISE 1: INTRODUCTION TO JAVASCRIPT
// =====================================================

// console.log() displays information in the browser console.

console.log("Welcome to JavaScript Programming!");
console.log("SPMS - Week 3, Day 1");


// =====================================================
// EXERCISE 2: VARIABLES AND CONSTANTS
// =====================================================

console.log("\n--- VARIABLES AND CONSTANTS ---");

// let declares a variable that can be reassigned.

let studentName = "Sample Student";
let studentLevel = 300;

// const declares a binding that cannot be reassigned.

const matricNumber = "DEMO/2026/001";
const institution = "UMYU";

console.log("Student Name:", studentName);
console.log("Matric Number:", matricNumber);
console.log("Institution:", institution);
console.log("Previous Level:", studentLevel);

// Reassigning an existing variable.

studentLevel = 400;

console.log("Current Level:", studentLevel);


// =====================================================
// EXERCISE 3: DATA TYPES
// =====================================================

console.log("\n--- DATA TYPES ---");

const department = "Computer Science"; // String
const age = 22;                        // Number
const isRegistered = true;             // Boolean

let phoneNumber;                       // Undefined

const profilePicture = null;           // Null

// typeof identifies the type of a value.

console.log(department, typeof department);
console.log(age, typeof age);
console.log(isRegistered, typeof isRegistered);
console.log(phoneNumber, typeof phoneNumber);

// typeof null returns "object" due to a historical
// JavaScript language behaviour.

console.log(profilePicture, typeof profilePicture);


// =====================================================
// EXERCISE 4: ARITHMETIC OPERATORS
// =====================================================

console.log("\n--- ARITHMETIC OPERATORS ---");

const maleStudents = 12;
const femaleStudents = 8;

const totalStudents = maleStudents + femaleStudents;

console.log("Total Students:", totalStudents);

console.log("Addition:", 10 + 5);
console.log("Subtraction:", 10 - 5);
console.log("Multiplication:", 10 * 5);
console.log("Division:", 10 / 5);
console.log("Remainder:", 10 % 3);
console.log("Exponentiation:", 2 ** 3);


// =====================================================
// EXERCISE 5: ASSIGNMENT OPERATORS
// =====================================================

console.log("\n--- ASSIGNMENT OPERATORS ---");

let registeredStudents = 20;

// Add five newly registered students.

registeredStudents += 5;

console.log("After Registration:", registeredStudents);

// Remove two students from the sample count.

registeredStudents -= 2;

console.log("Updated Count:", registeredStudents);


// =====================================================
// EXERCISE 6: COMPARISON OPERATORS
// =====================================================

console.log("\n--- COMPARISON OPERATORS ---");

console.log(400 === 400);   // true
console.log(400 !== 300);   // true
console.log(400 > 300);     // true
console.log(100 < 400);     // true
console.log(400 >= 400);    // true
console.log(300 <= 200);    // false

// Loose equality permits automatic type conversion.

console.log(400 == "400");  // true

// Strict equality compares without type conversion.

console.log(400 === "400"); // false


// =====================================================
// EXERCISE 7: LOGICAL OPERATORS
// =====================================================

console.log("\n--- LOGICAL OPERATORS ---");

const hasAccount = true;
const accountActive = true;
const isAdministrator = false;

// AND: Both conditions must be true.

console.log(
    "Active Account:",
    hasAccount && accountActive
);

// OR: At least one condition must be true.

console.log(
    "Has Account or Admin Role:",
    hasAccount || isAdministrator
);

// NOT: Reverses a Boolean value.

console.log(
    "Not an Administrator:",
    !isAdministrator
);


// =====================================================
// EXERCISE 8: CONDITIONAL STATEMENTS
// =====================================================

console.log("\n--- CONDITIONAL STATEMENTS ---");

// An if statement executes its block when
// the specified condition is true.

if (isRegistered) {
    console.log("Student is registered.");
} else {
    console.log("Student is not registered.");
}


// Multiple conditions using if...else if...else.

if (studentLevel === 100) {
    console.log("First-year student.");
} else if (studentLevel === 200) {
    console.log("Second-year student.");
} else if (studentLevel === 300) {
    console.log("Third-year student.");
} else if (studentLevel === 400) {
    console.log("Fourth-year student.");
} else if (studentLevel === 500) {
    console.log("Fifth-year student.");
} else {
    console.log("Invalid student level.");
}


// A switch statement compares a value against cases.

const userRole = "student";

switch (userRole) {

    case "student":
        console.log("Student interface.");
        break;

    case "admin":
        console.log("Administration interface.");
        break;

    default:
        console.log("Guest interface.");
}

// These conditions are programming demonstrations,
// not actual authorization mechanisms.


// =====================================================
// EXERCISE 9: LOOPS
// =====================================================

console.log("\n--- LOOPS ---");

// A for loop contains:
//
// 1. Initialization: let i = 1
// 2. Condition: i <= 5
// 3. Update: i++
//
// i++ increases the value of i by one.

for (let i = 1; i <= 5; i++) {
    console.log("Student Number:", i);
}


// A while loop repeats while its condition is true.

let counter = 1;

while (counter <= 3) {
    console.log("While Loop:", counter);
    counter++;
}


// A do...while loop executes its body at least once.

let attempt = 1;

do {
    console.log("Practice Attempt:", attempt);
    attempt++;
} while (attempt <= 3);


// =====================================================
// EXERCISE 10: FUNCTIONS
// =====================================================

console.log("\n--- FUNCTIONS ---");

// A function without parameters.

function displayWelcomeMessage() {
    console.log("Welcome to the SPMS portal.");
}

// Calling the function.

displayWelcomeMessage();


// A function with parameters and a return value.
//
// firstName and lastName are parameters.

function getFullName(firstName, lastName) {
    return firstName + " " + lastName;
}

// "Sample" and "Student" are arguments.

const fullName = getFullName("Sample", "Student");

console.log("Full Name:", fullName);


// A function that checks a student level.

function isValidLevel(level) {

    return (
        Number.isInteger(level) &&
        level >= 100 &&
        level <= 500 &&
        level % 100 === 0
    );
}

console.log("Is 400 valid?", isValidLevel(400));
console.log("Is 450 valid?", isValidLevel(450));
console.log("Is 600 valid?", isValidLevel(600));


// =====================================================
// EXERCISE 11: ARRAYS
// =====================================================

console.log("\n--- ARRAYS ---");

// An array stores an ordered collection of values.

const departments = [
    "Computer Science",
    "Mathematics",
    "Statistics"
];

// Array indexes begin at zero.

console.log("First Department:", departments[0]);
console.log("Second Department:", departments[1]);

// length returns the number of elements.

console.log("Number of Departments:", departments.length);

// push() adds an element to the end of an array.

departments.push("Physics");

console.log("Updated Departments:", departments);

// pop() removes the last element.

departments.pop();

console.log("After Removal:", departments);


// Using a for loop to access array elements.

for (let i = 0; i < departments.length; i++) {

    console.log(
        "Department " + (i + 1) + ":",
        departments[i]
    );
}


// Using for...of to access array values directly.

for (const item of departments) {
    console.log(item);
}


// =====================================================
// EXERCISE 12: OBJECTS
// =====================================================

console.log("\n--- OBJECTS ---");

// An object groups related properties together.

const student = {

    name: "Sample Student",
    matricNumber: "DEMO/2026/001",
    department: "Computer Science",
    level: 300,
    email: "student@example.com",
    active: true

};

// Display the entire object.

console.log(student);

// Access properties using dot notation.

console.log("Name:", student.name);
console.log("Department:", student.department);

// Access properties using bracket notation.

console.log("Level:", student["level"]);

// Modify an existing property.

student.level = 400;

// Add a new property.

student.institution = "UMYU";

console.log("Updated Student:", student);


// =====================================================
// EXERCISE 13: ARRAYS OF OBJECTS
// =====================================================

console.log("\n--- STUDENT RECORDS ---");

// Each object represents an individual student.
// The array represents a collection of students.

const students = [

    {
        matricNumber: "DEMO/2026/001",
        name: "Student One",
        department: "Computer Science",
        level: 400,
        active: true
    },

    {
        matricNumber: "DEMO/2026/002",
        name: "Student Two",
        department: "Computer Science",
        level: 300,
        active: true
    },

    {
        matricNumber: "DEMO/2026/003",
        name: "Student Three",
        department: "Statistics",
        level: 200,
        active: false
    }

];

// console.table() displays structured data as a table.

console.table(students);


// Display individual student names.

for (const record of students) {
    console.log("Student:", record.name);
}


// =====================================================
// EXERCISE 14: COUNTING ACTIVE STUDENTS
// =====================================================

console.log("\n--- STUDENT STATISTICS ---");

let activeCount = 0;
let inactiveCount = 0;

for (const record of students) {

    if (record.active) {
        activeCount++;
    } else {
        inactiveCount++;
    }

}

console.log("Total Students:", students.length);
console.log("Active Students:", activeCount);
console.log("Inactive Students:", inactiveCount);


// =====================================================
// EXERCISE 15: TEMPLATE LITERALS
// =====================================================

console.log("\n--- TEMPLATE LITERALS ---");

// Template literals use backticks instead of quotes.
//
// ${expression} inserts a value into the string.

const studentSummary = `
Student Profile Summary
-----------------------
Name: ${student.name}
Matric Number: ${student.matricNumber}
Department: ${student.department}
Level: ${student.level}
Institution: ${student.institution}
`;

console.log(studentSummary);


// =====================================================
// END OF PRACTICAL EXERCISES
// =====================================================

console.log("\nAll JavaScript exercises completed.");
