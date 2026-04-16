document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registerForm");
    if (!form) return;

    const msg = document.getElementById("registerMsg");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        msg.textContent = "";

        const data = {
            name: document.getElementById("name").value,
            email: document.getElementById("email").value,
            password: document.getElementById("password").value,
            password_confirmation: document.getElementById(
                "password_confirmation",
            ).value,
            role: document.getElementById("role")?.value || "user",
        };

        try {
            const res = await apiRequest("/register", {
                method: "POST",
                body: JSON.stringify(data),
            });

            msg.className = "text-success";
            msg.textContent = res.message;

            setTimeout(() => {
                window.location.href = "/login";
            }, 1500);
        } catch (err) {
            msg.className = "text-danger";

            if (err.errors) {
                msg.textContent = Object.values(err.errors).flat()[0];
            } else {
                msg.textContent = err.message || "Registration failed";
            }
        }
    });
});
