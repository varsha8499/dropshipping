/* =====================================
   Online Dropshipping System - script.js
===================================== */

/* ===== ADD TO CART BUTTON ===== */
document.addEventListener("DOMContentLoaded", function () {

    const addCartButtons = document.querySelectorAll(".product-card button");

    addCartButtons.forEach(button => {
        button.addEventListener("click", function () {
            alert("Product added to cart!");
        });
    });

});


/* ===== REMOVE ITEM FROM CART ===== */
document.addEventListener("DOMContentLoaded", function () {

    const removeButtons = document.querySelectorAll(".remove-btn");

    removeButtons.forEach(button => {
        button.addEventListener("click", function () {

            let confirmDelete = confirm("Are you sure you want to remove this item?");

            if (confirmDelete) {
                const row = this.closest("tr");
                row.remove();
            }
        });
    });

});


/* ===== SIMPLE LOGIN VALIDATION ===== */
function validateLogin() {

    const email = document.querySelector("input[name='email']");
    const password = document.querySelector("input[name='password']");

    if (email.value.trim() === "" || password.value.trim() === "") {
        alert("Please enter email and password");
        return false;
    }

    return true;
}


/* ===== REGISTER FORM VALIDATION ===== */
function validateRegister() {

    const password = document.querySelector("input[name='password']");
    const confirmPassword = document.querySelector("input[name='confirm_password']");

    if (password.value !== confirmPassword.value) {
        alert("Passwords do not match!");
        return false;
    }

    return true;
}


/* ===== CHECKOUT VALIDATION ===== */
function validateCheckout() {

    const inputs = document.querySelectorAll(".checkout-box input, .checkout-box textarea");

    for (let input of inputs) {
        if (input.value.trim() === "") {
            alert("Please fill all checkout details");
            return false;
        }
    }

    return true;
}
