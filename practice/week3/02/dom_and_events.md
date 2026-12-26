
# Week 3 – Day 2: DOM Manipulation and JavaScript Events

## 1. Introduction

The Document Object Model (DOM) is a programming
interface that represents an HTML document as
a structured tree of objects.

JavaScript uses the DOM to access, modify,
create and remove webpage elements.

The DOM allows developers to create interactive
web applications.

## 2. Understanding the DOM

When a browser loads an HTML document, it parses
the document and creates a DOM representation.

The document object provides access to the
webpage's content and structure.

The DOM represents elements, attributes and text
as objects that JavaScript can interact with.

## 3. Selecting HTML Elements

JavaScript provides several methods for selecting
elements from the DOM.

### getElementById()

Selects an element using its unique ID.

    const heading = document.getElementById("title");

### getElementsByClassName()

Selects elements using a class name.

    const cards = document.getElementsByClassName("card");

It returns a live HTMLCollection.

### getElementsByTagName()

Selects elements using their HTML tag name.

    const paragraphs = document.getElementsByTagName("p");

It also returns a live HTMLCollection.

### querySelector()

Selects the first element matching a CSS selector.

    const heading = document.querySelector("h1");

### querySelectorAll()

Selects all elements matching a CSS selector.

    const links = document.querySelectorAll("a");

It returns a static NodeList.

## 4. Reading and Modifying Content

### textContent

Reads or changes the text content of an element.

    heading.textContent = "Student Portal";

### innerHTML

Reads or changes the HTML markup inside an element.

    message.innerHTML = "<strong>Welcome!</strong>";

Do not insert untrusted user input using innerHTML.
Use textContent for plain text whenever possible.

### innerText

Reads or changes rendered text.

Unlike textContent, it considers rendered
visibility and layout.

## 5. Working with Attributes

The following methods allow JavaScript to
inspect and modify HTML attributes.

- getAttribute()
- setAttribute()
- removeAttribute()
- hasAttribute()

Example:

    const image = document.querySelector("img");

    image.setAttribute("alt", "Student profile picture");

## 6. Working with CSS Classes

The classList property allows JavaScript to
modify an element's CSS classes.

Common methods:

- add()
- remove()
- toggle()
- contains()
- replace()

Example:

    heading.classList.add("highlight");

## 7. Creating and Removing Elements

JavaScript can create new HTML elements.

Example:

    const paragraph = document.createElement("p");

    paragraph.textContent = "Welcome to SPMS";

    document.body.appendChild(paragraph);

An element can be removed using remove().

    paragraph.remove();

## 8. JavaScript Events

An event is an occurrence that a browser can
detect and that JavaScript can respond to.

Examples:

- click
- input
- change
- submit
- keydown
- keyup
- focus
- blur
- mouseover
- mouseout

## 9. Event Listeners

addEventListener() registers a function to
respond to an event.

Example:

    const button = document.querySelector("button");

    button.addEventListener("click", function () {
        console.log("Button clicked!");
    });

The first argument identifies the event type.

The second argument is the event handler function.

removeEventListener() removes a previously
registered event listener when the same
function reference is supplied.

## 10. The Event Object

An event handler can receive an event object
containing information about the event.

Example:

    button.addEventListener("click", function(event) {
        console.log(event.type);
        console.log(event.target);
    });

Useful event properties include:

- type
- target
- currentTarget

## 11. Form Submission

The submit event occurs when a form is submitted.

Example:

    const form = document.querySelector("form");

    form.addEventListener("submit", function(event) {
        event.preventDefault();

        console.log("Form submitted");
    });

preventDefault() prevents the browser's
default form submission behaviour.

## 12. Form Validation

Form validation checks whether submitted
information meets specified requirements.

Examples:

- Required fields must not be empty.
- Email addresses must have an acceptable format.
- Passwords must meet minimum requirements.
- Password confirmation must match.
- Matriculation numbers must be provided.

Client-side validation improves user experience.

Server-side validation is still required for
actual application security and data integrity.

## 13. Reading Form Values

Input elements expose their current values
through the value property.

Example:

    const studentName =
        document.querySelector("#studentName").value;

The trim() method removes whitespace from
the beginning and end of a string.

    const cleanedName = studentName.trim();

## 14. Displaying Feedback

JavaScript can dynamically display validation
messages to users.

Example:

    message.textContent = "Registration successful.";

The classList property can also be used to
apply success or error styling.

## 15. Application to SPMS

DOM manipulation and events will help implement:

- Registration form validation.
- Login form interaction.
- Password confirmation.
- Profile update feedback.
- Dynamic interface messages.
- Interactive administration pages.

## 16. Security Considerations

Client-side validation must never be treated
as a security boundary.

Users can disable JavaScript or manipulate
browser-side code.

The backend must independently validate
and process submitted information.

Passwords must never be stored or transmitted
through insecure client-side mechanisms.

## 17. Conclusion

The DOM and event system connect JavaScript
programming with HTML interfaces.

They provide the foundation for interactive
student registration, login and profile pages.
