// js/pages/login.js
export function initLoginPage() {
    const passwordInput = document.querySelector("#password");
    const togglePassword = document.querySelector("#toggle-password");
    const loginForm = document.querySelector("#login-form");

    // Toggle visualizzazione password
    if (passwordInput && togglePassword) {
        togglePassword.addEventListener("click", () => {
            const type = passwordInput.type === "password" ? "text" : "password";
            passwordInput.type = type;

            // Cambia icona (usa bi-eye / bi-eye-slash se Bootstrap Icons)
            togglePassword.classList.toggle("bi-eye");
            togglePassword.classList.toggle("bi-eye-slash");
        });
    }

    // Gestione submit con AJAX
    if (loginForm) {
        loginForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            const formData = new FormData(loginForm);
            const response = await fetch(loginForm.action, {
                method: "POST",
                body: formData,
            });

            const result = await response.json();

            if (result.success) {
                // Login riuscito, reindirizza ad admin dashboard
                window.location.href = ""; //////////////////////// da definire
            } else {
                // Mostra errore
                const errorBox = document.querySelector("#login-error");
                if (errorBox) {
                    errorBox.textContent = result.message;
                    errorBox.style.display = "block";
                }
            }
        });
    }
}