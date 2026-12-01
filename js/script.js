
// script.js : all JavaScript of the website
//   category filter (Courses page)
//   pop-up window to confirm delete
//   form validation (sign in, register, payment)



//  Category filter (Courses page) 
const filterButtons = document.querySelectorAll(".filter");
const cards = document.querySelectorAll(".card");

filterButtons.forEach(function (button) {
    button.addEventListener("click", function () {

        //  clicked button dark
        filterButtons.forEach(function (b) { b.classList.remove("active"); });
        button.classList.add("active");

        // data-category
        const category = button.dataset.category;

        //   cards of this category hide the others
        cards.forEach(function (card) {
            if (category === "all" || card.dataset.category === category) {
                card.style.display = "flex";
            } else {
                card.style.display = "none";
            }
        });
    });
});


//   Pop-up window to confirm delete 
const modal = document.getElementById("confirmModal");
const modalText = document.getElementById("modalText");
const modalConfirm = document.getElementById("modalConfirm");

function openModal(message, link) {
    modalText.textContent = message;
    modalConfirm.href = link;           // the delete page opens only if the user clicks "Yes"
    modal.classList.add("show");
}

function closeModal() {
    modal.classList.remove("show");
}

// every link with data-confirm="..." opens the pop-up instead of deleting directly
document.querySelectorAll("[data-confirm]").forEach(function (link) {
    link.addEventListener("click", function (event) {
        event.preventDefault();
        openModal(link.dataset.confirm, link.href);
    });
});

document.getElementById("modalCancel").addEventListener("click", closeModal);

// click on the dark background closes the pop-up
modal.addEventListener("click", function (event) {
    if (event.target === modal) closeModal();
});

// Esc key closes the pop-up
document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") closeModal();
});


//   Form validation 
function showError(input, message) {
    const small = input.nextElementSibling;   // the <small class="error-text"> under the input
    input.classList.add("invalid");
    if (small && small.classList.contains("error-text")) small.textContent = message;
}

function clearError(input) {
    const small = input.nextElementSibling;   // the <small class="error-text"> under the input
    input.classList.remove("invalid");
    if (small && small.classList.contains("error-text")) small.textContent = "";
}

function isEmail(value) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
}

// a list of rules: [input id, check function, error message]
function validate(form, rules, event) {
    let ok = true;
    rules.forEach(function (rule) {
        const input = document.getElementById(rule[0]);
        if (rule[1](input.value.trim())) {
            clearError(input);
        } else {
            showError(input, rule[2]);
            ok = false;
        }
    });
    if (!ok) event.preventDefault();      // stop sending the form
}

// Sign in
const loginForm = document.getElementById("loginForm");
if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        validate(loginForm, [
            ["email",    isEmail,                         "Please enter a valid email."],
            ["password", function (v) { return v !== ""; }, "Please enter your password."]
        ], event);
    });
}

// Create account
const registerForm = document.getElementById("registerForm");
if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        const password = document.getElementById("password").value;
        validate(registerForm, [
            ["name",     function (v) { return v !== ""; },        "Please enter your name."],
            ["email",    isEmail,                                  "Please enter a valid email."],
            ["password", function (v) { return v.length >= 6; },   "Password must be at least 6 characters."],
            ["confirm",  function (v) { return v === password && v !== ""; }, "Passwords do not match."]
        ], event);
    });
}

// Payment
const payForm = document.getElementById("payForm");
if (payForm) {
    const card = document.getElementById("card");
    const expiry = document.getElementById("expiry");

    // write the card number in groups of 4: 4242 4242 4242 4242
    card.addEventListener("input", function () {
        const digits = card.value.replace(/\D/g, "").slice(0, 16);
        card.value = digits.replace(/(\d{4})(?=\d)/g, "$1 ");
    });

    // add the "/" in the expiry date automatically: 08 / 28
    expiry.addEventListener("input", function () {
        const digits = expiry.value.replace(/\D/g, "").slice(0, 4);
        expiry.value = digits.length > 2 ? digits.slice(0, 2) + " / " + digits.slice(2) : digits;
    });

    payForm.addEventListener("submit", function (event) {
        validate(payForm, [
            ["name",   function (v) { return v !== ""; },                          "Please enter your full name."],
            ["email",  isEmail,                                                    "Please enter a valid email."],
            ["card",   function (v) { return /^\d{16}$/.test(v.replace(/\s/g, "")); }, "Card number must be 16 digits."],
            ["expiry", function (v) { return /^\d{2}\s?\/\s?\d{2}$/.test(v); },     "Use the format MM / YY."],
            ["cvc",    function (v) { return /^\d{3}$/.test(v); },                  "CVC must be 3 digits."]
        ], event);
    });

}

// ---------- 4) My purchases: show the latest status after going back ----------
// when the browser shows an old saved copy of the page (Back button), reload it
window.addEventListener("pageshow", function (event) {
    if (event.persisted && document.querySelector(".purchases")) location.reload();
});
