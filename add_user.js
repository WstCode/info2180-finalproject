console.log("Add User JavaScript loaded");

const form = document.getElementById("add-user-form");
const message = document.getElementById("message");

form.addEventListener("submit", async function (event) {

    event.preventDefault();

    console.log("Form submitted");

    message.textContent = "";
    message.classList.remove("success");

    const password = document.getElementById("password").value;

    // Password regular expression
    const passwordPattern = /^(?=.*[A-Za-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/;

    // Validate password
    if (!passwordPattern.test(password)) {

        message.textContent =
            "Password must contain at least 8 characters, one uppercase letter and one number.";

        return;
    }

    const formData = new FormData(form);

    try {

        const response = await fetch("create_user.php", {
            method: "POST",
            body: formData
        });

        console.log("Server status:", response.status);

        const result = await response.json();

        console.log("Server response:", result);

        message.textContent = result.message;

        if (response.ok && result.success) {
            message.classList.add("success");
            form.reset();
        }

    } catch (error) {

        console.error("User creation error:", error);

        message.textContent =
            "Unable to create user. Please try again.";

    }

});