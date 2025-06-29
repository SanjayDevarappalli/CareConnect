// Function to validate form
function validateForm() {
    // Get the password and confirm password fields
    var password = document.getElementById("password").value;
    var confirmPassword = document.getElementById("confirm_password").value;
    
    // Check if the passwords match
    if (password !== confirmPassword) {
        alert("Passwords do not match. Please try again.");
        return false; // Prevent form submission
    }
    
    // Check if the password is strong enough (optional)
    var passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{6,}$/; // Minimum 6 characters, with at least one letter and one number
    if (!passwordPattern.test(password)) {
        alert("Password must be at least 6 characters long and contain both letters and numbers.");
        return false; // Prevent form submission
    }

    alert("Account created successfully! Redirecting to login...");
    window.location.href = "login.html"; // Redirect to login page
    return true; // Allow form submission


    // If all validations pass, allow form submission
    return true;


}

