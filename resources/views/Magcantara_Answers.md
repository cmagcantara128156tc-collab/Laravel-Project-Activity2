# Activity 2: Forms in Laravel

## Task 1: Flow Explanation

The user enters an email in the form and submits it via POST.  
The server validates the email and stores it in the database if it is valid, unique, and the limit of 5 emails has not been reached.  
After submission, the page reloads and displays all saved emails dynamically.  
Each email has a Delete button to remove that specific email, and success or error messages appear using session flash messages.

## Task 2: Validation

The form uses server-side validation to ensure that:
- The email field is not empty.
- The input is in a valid email format.
- Duplicate emails are not allowed in the database.  
If validation fails, an error message is displayed using session flash messages.

## Task 3: Prevent Duplicate Emails

Before saving a new email, the system checks whether the email already exists in the database.  
If it does, it will not be added again, and an error message is displayed.  
This prevents duplicate entries in the email list.

## Task 4: Delete Button Per Email

Each saved email has a Delete button beside it.  
Clicking the Delete button removes only that specific email from the database.  
This is done by passing the email's unique ID to a DELETE route.

## Task 5: Improve UI Feedback

The system uses session flash messages to show success or error messages:  
- Success message after adding a valid email.  
- Error message if validation fails or email already exists.  
This improves user experience by giving immediate feedback.

## Task 6: Limit Entries

The system allows only 5 emails to be saved.  
If the user tries to add more than 5, a warning message is displayed, and the email is not added.  
This prevents overfilling the list and keeps the system manageable.

## Reflection Questions

**1. What is the difference between GET and POST?**  
- GET requests retrieve data from the server and show it in the browser.  
- POST requests send data to the server to be processed or saved.

**2. Why do we use @csrf in forms?**  
- To protect against Cross-Site Request Forgery (CSRF) attacks.  
- It ensures that the form submission is coming from your application and not a malicious source.

**3. What is session used for in this activity?**  
- Sessions temporarily store data, such as success/error messages, between requests.  
- They help display feedback messages after form submission.

**4. What happens if session is cleared?**  
- All temporary data stored in the session, including feedback messages, will be lost.  
- Previously saved emails in the session (if you were using session storage) will disappear.