const logoutForm = document.getElementById("logout-form");

logoutForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    try {
        const response = await fetch("logout.php", {
            method: "POST",
            body: new FormData(logoutForm)
        });

        const result = await response.json();

        if (response.ok && result.success) {
            window.location.replace("login.php");
        } else {
            alert("Logout failed.");
        }

    } catch (error) {
        alert("Unable to complete logout.");
    }
});