// Admin: live user search, suspend and activate

const userSearch = document.getElementById("q");
const userRole = document.getElementById("role");
const userStatus = document.getElementById("status");
const userError = document.getElementById("userError");

// CSS class of every account status
const statusClasses = {
    "Active": "active",
    "Pending Verification": "pending-verification",
    "Suspended": "suspended",
    "Rejected": "rejected"
};

function showError(text) {
    userError.textContent = text;
    userError.setAttribute("class", text === "" ? "alert error hidden" : "alert error");
}

// Sends the new status as JSON
async function changeStatus(id, status) {
    if (!confirm("Change the status of this account to " + status + "?")) {
        return;
    }

    const res = await fetch("index.php?action=user_status_json", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ csrf: document.getElementById("csrf").value, id: id, status: status })
    });

    showError(res.ok ? "" : "The status could not be changed. Reload the page and try again.");
    loadUsers();
}

function showUsers(users) {
    const tbody = document.getElementById("rows");
    const myId = Number(document.getElementById("myId").value);
    tbody.innerHTML = "";
    document.getElementById("count").textContent = users.length + " users";

    if (users.length === 0) {
        showEmptyRow(tbody, "No user was found.", 7);
    }

    users.forEach(function (user) {
        const row = document.createElement("tr");
        addElement(row, "td", "USR-" + (1000 + user.id));
        addElement(row, "td", user.full_name);
        addElement(row, "td", user.role);
        const contact = addElement(row, "td", user.email);
        addElement(contact, "small", " " + user.phone);
        addElement(row, "td", user.area + ", " + user.division);
        const status = addElement(row, "td", "");
        addElement(status, "span", user.status, "status-badge " + statusClasses[user.status]);

        const actions = addElement(row, "td", "");
        const buttons = addElement(actions, "div", "", "table-actions");
        const edit = addElement(buttons, "a", "Edit", "btn-secondary");
        edit.setAttribute("href", "index.php?action=user_edit&id=" + user.id);

        if (user.id !== myId) {
            const active = user.status === "Active";
            const button = addElement(buttons, "button", active ? "Suspend" : "Activate", active ? "btn-danger" : "btn-success");
            button.setAttribute("type", "button");
            button.addEventListener("click", function () {
                changeStatus(user.id, active ? "Suspended" : "Active");
            });
        }

        tbody.appendChild(row);
    });
}

function userQuery() {
    return "&q=" + encodeURIComponent(userSearch.value)
        + "&role=" + encodeURIComponent(userRole.value)
        + "&status=" + encodeURIComponent(userStatus.value);
}

async function loadUsers() {
    const query = userQuery();
    const res = await fetch("index.php?action=users_json" + query);

    if (!res.ok) {
        showError("The users could not be loaded.");
        return;
    }

    const users = await res.json();

    // Skip an old answer when the search has changed in the meantime
    if (query === userQuery()) {
        showUsers(users);
    }
}

userSearch.addEventListener("keyup", loadUsers);
userRole.addEventListener("change", loadUsers);
userStatus.addEventListener("change", loadUsers);
loadUsers();
