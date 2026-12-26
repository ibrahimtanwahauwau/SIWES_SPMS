
// =====================================================
// STUDENT PROFILE MANAGEMENT SYSTEM
// Week 3 - Day 2: DOM Manipulation and Events
// =====================================================

"use strict";


// =====================================================
// EXERCISE 1: SELECTING AND MODIFYING DOM ELEMENTS
// =====================================================

// document.getElementById() selects an element
// using its unique HTML id attribute.

const welcomeMessage =
    document.getElementById("welcomeMessage");

const changeMessageButton =
    document.getElementById("changeMessage");

const resetMessageButton =
    document.getElementById("resetMessage");


// Store the original message so that we can restore it.

const originalMessage = welcomeMessage.textContent;


// addEventListener() registers a function that runs
// whenever the specified event occurs.
//
// Here, the event is "click".

changeMessageButton.addEventListener("click", function () {

    // textContent changes the text inside the paragraph.

    welcomeMessage.textContent =
        "Welcome! Your SPMS interface is now interactive.";

});


resetMessageButton.addEventListener("click", function () {

    // Restore the original paragraph text.

    welcomeMessage.textContent = originalMessage;

});


// =====================================================
// EXERCISE 2: CLICK EVENT AND COUNTER
// =====================================================

const clickCounterButton =
    document.getElementById("clickCounter");

const clickResult =
    document.getElementById("clickResult");


// This variable keeps track of the number of clicks.

let clickCount = 0;


clickCounterButton.addEventListener("click", function () {

    // Increase the counter by one.

    clickCount++;

    // Display the updated value.

    clickResult.textContent =
        "Button clicked: " + clickCount + " times.";

});


// =====================================================
// EXERCISE 3: SELECTING FORM ELEMENTS
// =====================================================

const registrationForm =
    document.getElementById("registrationForm");

const studentNameInput =
    document.getElementById("studentName");

const matricNumberInput =
    document.getElementById("matricNumber");

const emailInput =
    document.getElementById("email");

const departmentInput =
    document.getElementById("department");

const passwordInput =
    document.getElementById("password");

const confirmPasswordInput =
    document.getElementById("confirmPassword");

const passwordStatus =
    document.getElementById("passwordStatus");

const formMessage =
    document.getElementById("formMessage");


// =====================================================
// EXERCISE 4: DISPLAYING FEEDBACK
// =====================================================

// This reusable function displays messages.
//
// message: the text to display.
// type: the CSS class that controls its appearance.

function displayMessage(message, type) {

    // textContent displays plain text safely.

    formMessage.textContent = message;

    // Remove any previous feedback styling.

    formMessage.classList.remove(
        "success",
        "error",
        "info"
    );

    // Apply the new feedback class.

    formMessage.classList.add(type);

}


// =====================================================
// EXERCISE 5: PASSWORD CONFIRMATION
// =====================================================

// The input event occurs whenever the user changes
// the value of an input field.

confirmPasswordInput.addEventListener("input", function () {

    const password = passwordInput.value;

    const confirmation = confirmPasswordInput.value;


    // Do not display a match result when the
    // confirmation field is still empty.

    if (confirmation === "") {

        passwordStatus.textContent = "";

        return;

    }


    // Compare both password values.

    if (password === confirmation) {

        passwordStatus.textContent =
            "Passwords match.";

        passwordStatus.style.color = "green";

    } else {

        passwordStatus.textContent =
            "Passwords do not match.";

        passwordStatus.style.color = "red";

    }

});


// =====================================================
// EXERCISE 6: FORM SUBMISSION AND VALIDATION
// =====================================================

// The submit event occurs when the user submits
// the registration form.
//
// preventDefault() prevents the browser from
// performing its normal form submission.

registrationForm.addEventListener("submit", function (event) {

    event.preventDefault();


    // Read the current values from the form fields.
    //
    // trim() removes unnecessary spaces at the
    // beginning and end of text values.

    const studentName = studentNameInput.value.trim();

    const matricNumber = matricNumberInput.value.trim();

    const email = emailInput.value.trim();

    const department = departmentInput.value.trim();

    const password = passwordInput.value;

    const confirmPassword = confirmPasswordInput.value;


    // ---------------------------------------------
    // VALIDATION 1: REQUIRED FIELDS
    // ---------------------------------------------

    if (
        studentName === "" ||
        matricNumber === "" ||
        email === "" ||
        department === "" ||
        password === "" ||
        confirmPassword === ""
    ) {

        displayMessage(
            "Please complete all the required fields.",
            "error"
        );

        return;

    }


    // ---------------------------------------------
    // VALIDATION 2: BASIC EMAIL FORMAT
    // ---------------------------------------------

    // This regular expression checks for a basic
    // email structure.
    //
    // It is a simple client-side check, not a
    // complete verification of an email address.

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;


    if (!emailPattern.test(email)) {

        displayMessage(
            "Please enter a valid email address.",
            "error"
        );

        return;

    }


    // ---------------------------------------------
    // VALIDATION 3: PASSWORD LENGTH
    // ---------------------------------------------

    if (password.length < 8) {

        displayMessage(
            "Password must contain at least 8 characters.",
            "error"
        );

        return;

    }


    // ---------------------------------------------
    // VALIDATION 4: PASSWORD CONFIRMATION
    // ---------------------------------------------

    if (password !== confirmPassword) {

        displayMessage(
            "The passwords do not match.",
            "error"
        );

        return;

    }


    // ---------------------------------------------
    // VALIDATION 5: ALL CHECKS PASSED
    // ---------------------------------------------

    displayMessage(
        "Registration information passed the client-side checks!",
        "success"
    );


    // Display the non-sensitive information in
    // the browser console for learning purposes.

    console.log("Registration validation completed.");

    console.log("Student Name:", studentName);

    console.log("Matric Number:", matricNumber);

    console.log("Email:", email);

    console.log("Department:", department);


    // Clear the form after successful validation.

    // Do not print or log passwords.

    registrationForm.reset();

    // Clear the password confirmation message.

    passwordStatus.textContent = "";

});


// =====================================================
// EXERCISE 7: DYNAMIC STUDENT INFORMATION
// =====================================================

const displayStudentButton =
    document.getElementById("displayStudent");

const studentInformation =
    document.getElementById("studentInformation");


// Create a sample student object.

const sampleStudent = {

    name: "Sample Student",

    matricNumber: "DEMO/2026/001",

    department: "Computer Science",

    level: 400

};


displayStudentButton.addEventListener("click", function () {

    // Template literals allow us to combine
    // normal text with JavaScript expressions.

    studentInformation.textContent = `
        Name: ${sampleStudent.name} |
        Matric Number: ${sampleStudent.matricNumber} |
        Department: ${sampleStudent.department} |
        Level: ${sampleStudent.level}
    `;

});


// =====================================================
// END OF DAY 2 PRACTICAL
// =====================================================

console.log("DOM and Events practical loaded successfully.");
