
const form = document.getElementById("login-form");
const message = document.getElementById("message");

form.addEventListener("submit", async function (event) {
    event.preventDefault();

    const formData = new FormData(form);

    message.textContent = "";
    message.classList.remove("success");

    try {
        const response = await fetch("authenticate.php", {
            method: "POST",
            body: formData
        });

        const result = await response.json();

        message.textContent = result.message;

        if (response.ok && result.success) {
            message.classList.add("success");

            window.location.href = "dashboard.php";
        }

    } catch (error) {
        message.textContent = "Unable to complete login. Please try again.";
    }
});
