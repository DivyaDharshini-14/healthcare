(async function () {
    if (!getToken()) {
        window.location.href = "login.html";
        return;
    }

    try {
        const response = await fetch(`${API_BASE_URL}/me`, {
            headers: authHeaders(),
        });

        if (!response.ok) {
            throw new Error("Unauthorized");
        }

        const user = await response.json();
        document.getElementById("userInfo").innerText =
            `Welcome ${user.name} (${user.role})`;
    } catch (error) {
        clearToken();
        window.location.href = "login.html";
    }
})();

function logout() {
    fetch(`${API_BASE_URL}/logout`, {
        method: "POST",
        headers: authHeaders(),
    }).finally(() => {
        clearToken();
        window.location.href = "login.html";
    });
}
