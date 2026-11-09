document.addEventListener("DOMContentLoaded", function () {
    const regForm = document.getElementById("registerForm");
    if (regForm) {
        regForm.addEventListener("submit", function (e) {
            const pass = document.getElementById("password").value;
            if (pass.length < 6) {
                alert("Password must be at least 6 characters long.");
                e.preventDefault();
            }
        });
    }
});