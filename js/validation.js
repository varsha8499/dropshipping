/* =====================================
   Form Validation - validation.js
===================================== */

/* ===== LOGIN FORM VALIDATION ===== */
function validateLogin() {

    const email = document.querySelector("input[name='email']");
    const password = document.querySelector("input[name='password']");

    if (email.value.trim() === "") {
        alert("Email is required");
        email.focus();
        return false;
    }

    if (password.value.trim() === "") {
        alert("Password is required");
        password.focus();
        return false;
    }

    return true;
}


/* ===== REGISTER FORM VALIDATION ===== */
function validateRegister() {

    const name = document.querySelector("input[name='name']");
    const email = document.querySelector("input[name='email']");
    const phone = document.querySelector("input[name='phone']");
    const password = document.querySelector("input[name='password']");
    const confirmPassword = document.querySelector("input[name='confirm_password']");

    if (name.value.trim() === "") {
        alert("Name is required");
        name.focus();
        return false;
    }

    if (email.value.trim() === "") {
        alert("Email is required");
        email.focus();
        return false;
    }

    if (!email.value.includes("@")) {
        alert("Enter valid email");
        email.focus();
        return false;
    }

    if (phone.value.length < 10) {
        alert("Enter valid phone number");
        phone.focus();
        return false;
    }

    if (password.value.length < 6) {
        alert("Password must be at least 6 characters");
        password.focus();
        return false;
    }

    if (password.value !== confirmPassword.value) {
        alert("Passwords do not match");
        confirmPassword.focus();
        return false;
    }

    return true;
}


/* ===== CHECKOUT FORM VALIDATION ===== */
function validateCheckout() {

    const name = document.querySelector("input[name='name']");
    const phone = document.querySelector("input[name='phone']");
    const address = document.querySelector("textarea[name='address']");
    const payment = document.querySelector("select[name='payment_method']");

    if (name.value.trim() === "") {
        alert("Enter your name");
        return false;
    }

    if (phone.value.length < 10) {
        alert("Enter valid phone number");
        return false;
    }

    if (address.value.trim() === "") {
        alert("Address is required");
        return false;
    }

    if (payment.value === "") {
        alert("Please select payment method");
        return false;
    }

    return true;
}
