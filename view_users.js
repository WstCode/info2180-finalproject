const usersTable = document.getElementById("users-table");
const message = document.getElementById("message");

async function loadUsers() {

    try {

        const response = await fetch("get_users.php", {
            method: "GET",
            cache: "no-store"
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            message.textContent = result.message;
            return;
        }

        // Clear existing table rows
        usersTable.replaceChildren();

        // Display each user
        result.users.forEach(function (user) {

            const row = document.createElement("tr");

            const name = document.createElement("td");
            name.textContent = user.firstname + " " + user.lastname;

            const email = document.createElement("td");
            email.textContent = user.email;

            const role = document.createElement("td");
            role.textContent = user.Role;

            const created = document.createElement("td");
            created.textContent = user.created_at;

            row.appendChild(name);
            row.appendChild(email);
            row.appendChild(role);
            row.appendChild(created);

            usersTable.appendChild(row);

        });

    } catch (error) {

        console.error(error);
        message.textContent = "Unable to load users.";

    }
}

// Load users when the page opens
loadUsers();