// Loaded on every page after login

// Creates an element with text and an optional CSS class
function addElement(parent, tag, text, cssClass) {
    const element = document.createElement(tag);
    element.textContent = text;
    if (cssClass) {
        element.setAttribute("class", cssClass);
    }
    parent.appendChild(element);
    return element;
}

// Shows one message over the whole width of a table
function showEmptyRow(tbody, text, columns) {
    const row = document.createElement("tr");
    const cell = addElement(row, "td", text, "empty-state");
    cell.setAttribute("colspan", columns);
    tbody.appendChild(row);
}

// Notification bell
const bellPanel = document.getElementById("bellPanel");
let bellOpen = false;

async function loadAlerts() {
    const res = await fetch("index.php?action=alerts_json");
    if (!res.ok) {
        return;
    }

    const alerts = await res.json();
    document.getElementById("bellCount").textContent = alerts.length;
    bellPanel.innerHTML = "";

    if (alerts.length === 0) {
        addElement(bellPanel, "p", "No notification.");
    }

    alerts.forEach(function (item) {
        const box = addElement(bellPanel, "div", "", "notif-item");
        addElement(box, "strong", item.title);
        addElement(box, "p", item.message);
        addElement(box, "small", item.priority + ", " + item.created_at);
    });
}

document.getElementById("bell").addEventListener("click", function () {
    bellOpen = !bellOpen;
    bellPanel.setAttribute("class", bellOpen ? "notif-panel" : "notif-panel hidden");
});

loadAlerts();
