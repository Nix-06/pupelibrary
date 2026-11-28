
// SHOW OR HIDE PASSWORD

const passwordInput = document.getElementById("password");
const togglePassword = document.getElementById("togglePassword");
const passwordIcon = document.getElementById("passwordIcon");

if (passwordInput && togglePassword && passwordIcon) {

    togglePassword.addEventListener("click", function () {

        if (passwordInput.type === "password") {

            passwordInput.type = "text";
            passwordIcon.classList.replace("bi-eye-slash", "bi-eye");
            togglePassword.setAttribute("aria-label", "Hide password");

        } else {

            passwordInput.type = "password";
            passwordIcon.classList.replace("bi-eye", "bi-eye-slash");
            togglePassword.setAttribute("aria-label", "Show password");

        }

    });

}


// TEMPORARY LOGIN FORM HANDLING

const loginForm = document.getElementById("loginForm");
const loginMessage = document.getElementById("loginMessage");

if (loginForm) {

    loginForm.addEventListener("submit", function (event) {

        event.preventDefault();

        loginMessage.textContent =
            "Login functionality will be available after backend integration.";

    });

}


// TEMPORARY SIGN UP FORM HANDLING

const signupForm = document.getElementById("signupForm");
const signupMessage = document.getElementById("signupMessage");

if (signupForm) {

    signupForm.addEventListener("submit", function (event) {

        event.preventDefault();

        signupMessage.textContent =
            "Registration will be available after backend integration.";

    });

}
