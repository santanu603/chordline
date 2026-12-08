/* ========================================
   CHORDLINE ADMIN PORTAL
   Login JavaScript
======================================== */

document.addEventListener("DOMContentLoaded", function () {

    // ====================================
    // Password Visibility
    // ====================================

    const passwordInput = document.getElementById(
        "password"
    );

    const passwordToggle = document.getElementById(
        "password-toggle"
    );

    if (passwordInput && passwordToggle) {

        passwordToggle.addEventListener(
            "click",
            function () {

                const isHidden =
                    passwordInput.type === "password";

                passwordInput.type = isHidden

                    ? "text"

                    : "password";

                const icon = passwordToggle.querySelector("i");

                if (icon) {

                    icon.className = isHidden

                        ? "fa-regular fa-eye-slash"

                        : "fa-regular fa-eye";

                }

                passwordToggle.setAttribute(

                    "aria-label",

                    isHidden

                        ? "Hide password"

                        : "Show password"

                );

                passwordToggle.setAttribute(

                    "aria-pressed",

                    String(isHidden)

                );

            }
        );

    }


    // ====================================
    // Login Form Loading State
    // ====================================

    const loginForm = document.getElementById(
        "login-form"
    );

    const loginButton = document.getElementById(
        "login-button"
    );

    if (loginForm && loginButton) {

        const originalContent = loginButton.innerHTML;

        loginForm.addEventListener(
            "submit",
            function () {

                loginButton.disabled = true;

                loginButton.innerHTML = `

                    <i class="fa-solid fa-spinner fa-spin"></i>

                    <span>Signing In...</span>

                `;

            }
        );

        window.addEventListener(
            "pageshow",
            function () {

                loginButton.disabled = false;

                loginButton.innerHTML = originalContent;

            }
        );

    }

    console.log("ChordLine admin login initialized.");

});